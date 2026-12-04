(() => {
    const textarea = document.getElementById('code');
    const languageSelect = document.getElementById('language');
    const suggestions = document.getElementById('codeSuggestions');
    const editor = document.getElementById('codeEditor');
    const highlight = document.getElementById('codeHighlight');
    const highlightContent = document.getElementById('codeHighlightContent');
    const gutter = document.getElementById('codeGutter');
    const activeLine = document.getElementById('codeActiveLine');
    const positionStatus = document.getElementById('editorPosition');
    const lineStatus = document.getElementById('editorLines');
    const searchPanel = editor?.querySelector('[data-editor-search]');
    const searchInput = document.getElementById('editorSearch');
    const searchCount = editor?.querySelector('[data-search-count]');
    const themeButton = editor?.querySelector('[data-theme-toggle]');
    const searchMatches = [];
    let activeSearchIndex = -1;
    let lastSearchQuery = null;
    let renderMatchIndex = 0;

    if (!textarea || !languageSelect || !suggestions || !editor || !highlight || !highlightContent || !gutter || !activeLine) return;

    const completions = {
        python: [
            { label: 'print', detail: 'Built-in function', insert: 'print()', cursorOffset: 'print('.length },
            { label: 'input', detail: 'Read a line from input', insert: 'input()', cursorOffset: 'input('.length },
            { label: 'len', detail: 'Built-in function', insert: 'len()', cursorOffset: 'len('.length },
            { label: 'range', detail: 'Generate a range of numbers', insert: 'range()', cursorOffset: 'range('.length },
            { label: 'enumerate', detail: 'Loop with index and value', insert: 'enumerate()', cursorOffset: 'enumerate('.length },
            { label: 'def', detail: 'Function definition', insert: 'def ' },
            { label: 'class', detail: 'Class definition', insert: 'class ' },
            { label: 'if', detail: 'Conditional statement', insert: 'if ' },
            { label: 'elif', detail: 'Additional condition', insert: 'elif ' },
            { label: 'else', detail: 'Alternative branch', insert: 'else:' },
            { label: 'for', detail: 'Loop over a range', insert: 'for i in range():\n    ', cursorOffset: 'for i in range('.length },
            { label: 'while', detail: 'While loop', insert: 'while ' },
            { label: 'return', detail: 'Return from a function', insert: 'return ' },
            { label: 'import', detail: 'Import a module', insert: 'import ' },
            { label: 'try', detail: 'Exception handling', insert: 'try:\n    \nexcept Exception as error:\n    ', cursorOffset: 'try:\n    '.length },
            { label: 'if __name__', detail: 'Main module entry point', insert: 'if __name__ == "__main__":\n    ', cursorOffset: 'if __name__ == "__main__":\n    '.length },
        ],
        cpp: [
            { label: 'include', detail: 'Include standard headers', insert: 'include <bits/stdc++.h>' },
            { label: 'using namespace std', detail: 'Use the standard namespace', insert: 'using namespace std;' },
            { label: 'main', detail: 'Program entry point', insert: 'int main() {\n    \n    return 0;\n}', cursorOffset: 'int main() {\n    '.length },
            { label: 'cout', detail: 'Write to standard output', insert: 'cout << ' },
            { label: 'cin', detail: 'Read from standard input', insert: 'cin >> ' },
            { label: 'vector', detail: 'Standard dynamic array', insert: 'vector<int> ' },
            { label: 'string', detail: 'Standard string type', insert: 'string ' },
            { label: 'long long', detail: '64-bit integer type', insert: 'long long ' },
            { label: 'for', detail: 'Loop statement', insert: 'for (int i = 0; i < ; ++i) {\n    \n}', cursorOffset: 'for (int i = 0; i < '.length },
            { label: 'while', detail: 'While loop', insert: 'while () {\n    \n}', cursorOffset: 'while ('.length },
            { label: 'if', detail: 'Conditional statement', insert: 'if () {\n    \n}', cursorOffset: 'if ('.length },
            { label: 'else', detail: 'Alternative branch', insert: 'else {\n    \n}', cursorOffset: 'else {\n    '.length },
            { label: 'sort', detail: 'Sort a range', insert: 'sort()', cursorOffset: 'sort('.length },
            { label: 'push_back', detail: 'Append to a vector', insert: 'push_back()', cursorOffset: 'push_back('.length },
            { label: 'return', detail: 'Return from a function', insert: 'return ' },
        ],
    };

    const pythonKeywords = new Set([
        'and', 'as', 'assert', 'async', 'await', 'break', 'class', 'continue', 'def',
        'del', 'elif', 'else', 'except', 'finally', 'for', 'from', 'global', 'if',
        'import', 'in', 'is', 'lambda', 'nonlocal', 'not', 'or', 'pass', 'raise',
        'return', 'try', 'while', 'with', 'yield',
    ]);
    const pythonBuiltins = new Set([
        'abs', 'all', 'any', 'bool', 'dict', 'enumerate', 'filter', 'float', 'int',
        'len', 'list', 'map', 'max', 'min', 'open', 'print', 'range', 'set', 'sorted',
        'str', 'sum', 'tuple', 'zip',
    ]);
    const cppKeywords = new Set([
        'alignas', 'auto', 'bool', 'break', 'case', 'catch', 'char', 'class', 'const',
        'constexpr', 'continue', 'default', 'delete', 'do', 'double', 'else', 'enum',
        'explicit', 'extern', 'false', 'float', 'for', 'friend', 'if', 'inline', 'int',
        'long', 'namespace', 'new', 'noexcept', 'nullptr', 'private', 'protected',
        'public', 'return', 'short', 'signed', 'sizeof', 'static', 'struct', 'switch',
        'template', 'this', 'throw', 'true', 'try', 'typedef', 'typename', 'union',
        'unsigned', 'using', 'virtual', 'void', 'volatile', 'while',
    ]);
    const cppTypes = new Set(['array', 'map', 'pair', 'queue', 'set', 'string', 'unordered_map', 'vector']);
    const pythonTypes = new Set(['bool', 'dict', 'float', 'int', 'list', 'set', 'str', 'tuple']);
    const pythonLexer = /#[^\n]*|(?:[rRuUbBfF]{0,2})(?:"""[\s\S]*?"""|'''[\s\S]*?'''|"(?:\\.|[^"\\])*"|'(?:\\.|[^'\\])*')|\b(?:0[xX][\da-fA-F]+|\d+(?:\.\d+)?(?:[eE][+-]?\d+)?)\b|\b[A-Za-z_]\w*(?=\s*\()|\b[A-Za-z_]\w*\b|[+\-*\/%=<>!&|^~]+/g;
    const cppLexer = /^[ \t]*#.*$|\/\/[^\n]*|\/\*[\s\S]*?\*\/|"(?:\\.|[^"\\])*"|'(?:\\.|[^'\\])*'|\b(?:0[xX][\da-fA-F]+|\d+(?:\.\d+)?(?:[eE][+-]?\d+)?)\b|\b[A-Za-z_]\w*(?=\s*\()|\b[A-Za-z_]\w*\b|[+\-*\/%=<>!&|^~]+/gm;

    let activeIndex = 0;
    let currentItems = [];

    const currentLanguage = () => languageSelect.value === 'python' ? 'python' : 'cpp';
    const languageLabel = () => currentLanguage() === 'python' ? 'Python 3' : 'C++17';
    const escapeHtml = (text) => text.replace(/[&<>"']/g, (character) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;',
    })[character]);

    const tokenClass = (token, source, index, language) => {
        if (language === 'python') {
            if (token.startsWith('#')) return 'token-comment';
            if (/^(?:[rRuUbBfF]{0,2})["']/.test(token)) return 'token-string';
            if (/^\d/.test(token)) return 'token-number';
            if (['True', 'False', 'None'].includes(token)) return 'token-constant';
            if (pythonKeywords.has(token)) return 'token-keyword';
            if (pythonBuiltins.has(token)) return 'token-builtin';
            if (pythonTypes.has(token)) return 'token-type';
        } else {
            if (token.startsWith('#')) return 'token-preprocessor';
            if (token.startsWith('//') || token.startsWith('/*')) return 'token-comment';
            if (token.startsWith('"') || token.startsWith("'")) return 'token-string';
            if (/^\d/.test(token)) return 'token-number';
            if (['true', 'false', 'nullptr'].includes(token)) return 'token-constant';
            if (cppKeywords.has(token)) return 'token-keyword';
            if (cppTypes.has(token)) return 'token-type';
        }

        if (/^[A-Za-z_]\w*$/.test(token) && /^\s*\(/.test(source.slice(index + token.length))) {
            return 'token-function';
        }
        if (/^[+\-*\/%=<>!&|^~]+$/.test(token)) return 'token-operator';

        return '';
    };

    const renderChunk = (text, offset, className) => {
        let content = '';
        let cursor = 0;

        while (searchMatches[renderMatchIndex] && searchMatches[renderMatchIndex].end <= offset) {
            renderMatchIndex++;
        }
        let index = renderMatchIndex;
        while (index < searchMatches.length) {
            const match = searchMatches[index];
            if (match.start >= offset + text.length) break;

            const start = Math.max(0, match.start - offset);
            const end = Math.min(text.length, match.end - offset);
            if (end <= cursor) {
                index++;
                continue;
            }
            if (start > cursor) content += escapeHtml(text.slice(cursor, start));
            const activeClass = index === activeSearchIndex ? ' is-active' : '';
            content += `<mark class="code-search-match${activeClass}">${escapeHtml(text.slice(start, end))}</mark>`;
            cursor = end;
            if (match.end <= offset + text.length) {
                renderMatchIndex = ++index;
            } else {
                renderMatchIndex = index;
                break;
            }
        }

        if (cursor < text.length) content += escapeHtml(text.slice(cursor));
        return className ? `<span class="${className}">${content}</span>` : content;
    };

    const renderHighlight = () => {
        const source = textarea.value;
        const language = currentLanguage();
        const lexer = language === 'python' ? pythonLexer : cppLexer;
        let html = '';
        let cursor = 0;

        renderMatchIndex = 0;
        lexer.lastIndex = 0;
        for (const match of source.matchAll(lexer)) {
            if (match.index > cursor) html += renderChunk(source.slice(cursor, match.index), cursor, '');
            const className = tokenClass(match[0], source, match.index, language);
            html += renderChunk(match[0], match.index, className);
            cursor = match.index + match[0].length;
        }
        if (cursor < source.length) html += renderChunk(source.slice(cursor), cursor, '');

        highlightContent.innerHTML = html || '&#8203;';
    };

    const updateLineNumbers = () => {
        const count = textarea.value.split('\n').length;
        gutter.textContent = Array.from({ length: count }, (_, index) => index + 1).join('\n');
        lineStatus.textContent = `${count} ${count === 1 ? 'line' : 'lines'}`;
    };

    const updateCursorStatus = () => {
        const beforeCursor = textarea.value.slice(0, textarea.selectionStart);
        const lineStart = beforeCursor.lastIndexOf('\n') + 1;
        const line = beforeCursor.split('\n').length;
        const column = textarea.selectionStart - lineStart + 1;
        positionStatus.textContent = `Ln ${line}, Col ${column}`;
        const lineHeight = Number.parseFloat(window.getComputedStyle(textarea).lineHeight) || 21.8;
        activeLine.style.transform = `translateY(${16 + (line - 1) * lineHeight - textarea.scrollTop}px)`;
    };

    const updateSearchMatches = () => {
        searchMatches.length = 0;
        const query = searchInput?.value.toLowerCase() || '';
        const source = textarea.value.toLowerCase();
        let cursor = 0;

        if (query) {
            let index = source.indexOf(query, cursor);
            while (index !== -1) {
                searchMatches.push({ start: index, end: index + query.length });
                cursor = index + query.length;
                index = source.indexOf(query, cursor);
            }
        }

        if (query !== lastSearchQuery) {
            activeSearchIndex = searchMatches.length ? 0 : -1;
            lastSearchQuery = query;
        } else {
            activeSearchIndex = searchMatches.length ? Math.min(Math.max(activeSearchIndex, 0), searchMatches.length - 1) : -1;
        }
        if (searchCount) {
            searchCount.textContent = query
                ? (searchMatches.length ? `${activeSearchIndex + 1}/${searchMatches.length}` : 'No results')
                : '';
        }
        renderHighlight();
    };

    const navigateSearch = (direction) => {
        if (searchMatches.length === 0) return;
        activeSearchIndex = (activeSearchIndex + direction + searchMatches.length) % searchMatches.length;
        const match = searchMatches[activeSearchIndex];
        textarea.focus();
        textarea.setSelectionRange(match.start, match.end);
        updateCursorStatus();
        if (searchCount) searchCount.textContent = `${activeSearchIndex + 1}/${searchMatches.length}`;
        renderHighlight();
    };

    const openSearch = () => {
        searchPanel.hidden = false;
        const selection = textarea.value.slice(textarea.selectionStart, textarea.selectionEnd);
        if (selection && !selection.includes('\n')) searchInput.value = selection;
        updateSearchMatches();
        searchInput.focus();
        searchInput.select();
    };

    const closeSearch = () => {
        searchPanel.hidden = true;
        textarea.focus();
    };

    const toggleTheme = () => {
        const light = editor.dataset.theme !== 'light';
        editor.dataset.theme = light ? 'light' : 'dark';
        themeButton.setAttribute('aria-pressed', String(light));
        themeButton.textContent = light ? 'Dark theme' : 'Light theme';
    };

    const renderEditor = () => {
        renderHighlight();
        updateLineNumbers();
        updateCursorStatus();
    };

    const currentPrefix = () => {
        const beforeCursor = textarea.value.slice(0, textarea.selectionStart);
        const match = beforeCursor.match(/[A-Za-z_][A-Za-z0-9_]*$/);

        return match ? match[0] : '';
    };

    const closeSuggestions = () => {
        suggestions.classList.remove('is-open');
        suggestions.replaceChildren();
        suggestions.setAttribute('aria-expanded', 'false');
        textarea.setAttribute('aria-expanded', 'false');
        textarea.removeAttribute('aria-activedescendant');
        currentItems = [];
    };

    const placeSuggestions = () => {
        const shell = textarea.parentElement;
        const mirror = document.createElement('div');
        const style = window.getComputedStyle(textarea);
        const copiedStyles = [
            'fontFamily', 'fontSize', 'fontWeight', 'fontStyle', 'letterSpacing',
            'lineHeight', 'textIndent', 'textTransform', 'padding', 'border',
            'boxSizing', 'tabSize',
        ];

        mirror.style.position = 'absolute';
        mirror.style.visibility = 'hidden';
        mirror.style.whiteSpace = 'pre';
        mirror.style.width = style.width;
        mirror.style.left = `${textarea.offsetLeft}px`;
        mirror.style.top = `${textarea.offsetTop}px`;
        copiedStyles.forEach((property) => {
            mirror.style[property] = style[property];
        });
        mirror.textContent = textarea.value.slice(0, textarea.selectionStart);

        const marker = document.createElement('span');
        marker.textContent = '\u200b';
        mirror.appendChild(marker);
        shell.appendChild(mirror);

        const shellRect = shell.getBoundingClientRect();
        const markerRect = marker.getBoundingClientRect();
        const lineHeight = Number.parseFloat(style.lineHeight) || Number.parseFloat(style.fontSize) * 1.5;
        const left = markerRect.left - shellRect.left - textarea.scrollLeft;
        let top = markerRect.bottom - shellRect.top - textarea.scrollTop + 2;

        suggestions.style.left = `${Math.max(0, Math.min(left, shell.clientWidth - suggestions.offsetWidth))}px`;
        if (top + suggestions.offsetHeight > shell.clientHeight) {
            top = Math.max(0, top - suggestions.offsetHeight - lineHeight);
        }
        suggestions.style.top = `${Math.max(0, top || textarea.offsetTop + lineHeight)}px`;
        mirror.remove();
    };

    const setActiveItem = (index) => {
        activeIndex = (index + currentItems.length) % currentItems.length;
        suggestions.querySelectorAll('[role="option"]').forEach((item, itemIndex) => {
            const isActive = itemIndex === activeIndex;
            item.setAttribute('aria-selected', String(isActive));
            if (isActive) {
                textarea.setAttribute('aria-activedescendant', item.id);
                item.scrollIntoView({ block: 'nearest' });
            }
        });
    };

    const acceptSuggestion = (item) => {
        const beforeCursor = textarea.value.slice(0, textarea.selectionStart);
        const match = beforeCursor.match(/[A-Za-z_][A-Za-z0-9_]*$/);
        const start = match ? textarea.selectionStart - match[0].length : textarea.selectionStart;

        textarea.setRangeText(item.insert, start, textarea.selectionEnd);
        const cursor = start + (item.cursorOffset ?? item.insert.length);
        textarea.setSelectionRange(cursor, cursor);
        textarea.dispatchEvent(new Event('input', { bubbles: true }));
        closeSuggestions();
        textarea.focus();
    };

    const showSuggestions = (force = false) => {
        const prefix = currentPrefix();
        if (!force && prefix.length < 2) {
            closeSuggestions();
            return;
        }

        const normalizedPrefix = prefix.toLowerCase();
        currentItems = completions[currentLanguage()].filter((item) =>
            item.label.toLowerCase().startsWith(normalizedPrefix)
        );

        if (currentItems.length === 0) {
            closeSuggestions();
            return;
        }

        suggestions.replaceChildren();
        currentItems.forEach((item, index) => {
            const option = document.createElement('button');
            option.type = 'button';
            option.id = `code-suggestion-${index}`;
            option.className = 'code-editor-suggestion';
            option.setAttribute('role', 'option');
            option.setAttribute('aria-selected', 'false');
            option.addEventListener('mousedown', (event) => event.preventDefault());
            option.addEventListener('click', () => acceptSuggestion(item));

            const label = document.createElement('span');
            label.className = 'code-editor-suggestion-label';
            label.textContent = item.label;
            const detail = document.createElement('span');
            detail.className = 'code-editor-suggestion-detail';
            detail.textContent = item.detail;
            option.append(label, detail);
            suggestions.appendChild(option);
        });

        suggestions.classList.add('is-open');
        suggestions.setAttribute('aria-expanded', 'true');
        textarea.setAttribute('aria-expanded', 'true');
        activeIndex = 0;
        placeSuggestions();
        setActiveItem(activeIndex);
    };

    const indentSelection = () => {
        const start = textarea.selectionStart;
        const end = textarea.selectionEnd;
        const value = textarea.value;

        if (start === end) {
            textarea.setRangeText('    ', start, end, 'end');
            textarea.dispatchEvent(new Event('input', { bubbles: true }));
            return;
        }

        const lineStart = value.lastIndexOf('\n', start - 1) + 1;
        const nextLineBreak = value.indexOf('\n', end);
        const blockEnd = nextLineBreak === -1 ? value.length : nextLineBreak;
        const lines = value.slice(lineStart, blockEnd).split('\n');
        textarea.setRangeText(lines.map((line) => `    ${line}`).join('\n'), lineStart, blockEnd);
        textarea.setSelectionRange(start + 4, end + lines.length * 4);
        textarea.dispatchEvent(new Event('input', { bubbles: true }));
    };

    const toggleComment = () => {
        const value = textarea.value;
        const start = textarea.selectionStart;
        const end = textarea.selectionEnd;
        const lineStart = value.lastIndexOf('\n', start - 1) + 1;
        const lastSelectedPosition = end > start ? end - 1 : start;
        const nextLineBreak = value.indexOf('\n', lastSelectedPosition);
        const blockEnd = nextLineBreak === -1 ? value.length : nextLineBreak;
        const lines = value.slice(lineStart, blockEnd).split('\n');
        const marker = currentLanguage() === 'python' ? '#' : '//';
        const uncomment = lines.some((line) => line.trim())
            && lines.filter((line) => line.trim()).every((line) =>
                new RegExp(`^\\s*${marker === '#' ? '#' : '\/\/'}`).test(line)
            );
        const updatedLines = lines.map((line) => {
            if (!line.trim()) return line;
            if (uncomment) {
                return line.replace(new RegExp(`^(\\s*)${marker === '#' ? '#' : '\/\/'}\\s?`), '$1');
            }
            return line.replace(/^(\s*)/, `$1${marker} `);
        });
        const updated = updatedLines.join('\n');
        textarea.setRangeText(updated, lineStart, blockEnd);
        if (start === end) {
            const indentation = updated.match(/^\s*/)[0].length;
            const cursor = lineStart + indentation + (uncomment ? 0 : marker.length + 1);
            textarea.setSelectionRange(cursor, cursor);
        } else {
            textarea.setSelectionRange(lineStart, lineStart + updated.length);
        }
        textarea.dispatchEvent(new Event('input', { bubbles: true }));
    };

    const insertPair = (open, close) => {
        const start = textarea.selectionStart;
        const end = textarea.selectionEnd;
        const selected = textarea.value.slice(start, end);
        textarea.setRangeText(`${open}${selected}${close}`, start, end);
        textarea.setSelectionRange(start + 1, start + 1 + selected.length);
        textarea.dispatchEvent(new Event('input', { bubbles: true }));
    };

    const syncScroll = () => {
        highlight.style.transform = `translate(${-textarea.scrollLeft}px, ${-textarea.scrollTop}px)`;
        gutter.style.transform = `translateY(${-textarea.scrollTop}px)`;
        updateCursorStatus();
        if (suggestions.classList.contains('is-open')) placeSuggestions();
    };

    editor.querySelector('[data-search-toggle]').addEventListener('click', openSearch);
    editor.querySelector('[data-search-previous]').addEventListener('click', () => navigateSearch(-1));
    editor.querySelector('[data-search-next]').addEventListener('click', () => navigateSearch(1));
    editor.querySelector('[data-search-close]').addEventListener('click', closeSearch);
    themeButton.addEventListener('click', toggleTheme);
    searchInput.addEventListener('input', updateSearchMatches);
    searchInput.addEventListener('keydown', (event) => {
        if (event.key === 'Enter') {
            event.preventDefault();
            navigateSearch(event.shiftKey ? -1 : 1);
        } else if (event.key === 'Escape') {
            event.preventDefault();
            closeSearch();
        }
    });

    textarea.addEventListener('input', () => {
        renderEditor();
        updateSearchMatches();
        showSuggestions();
    });
    textarea.addEventListener('click', () => {
        updateCursorStatus();
        showSuggestions();
    });
    textarea.addEventListener('keyup', updateCursorStatus);
    textarea.addEventListener('select', updateCursorStatus);
    textarea.addEventListener('scroll', () => {
        syncScroll();
    });
    window.addEventListener('resize', () => {
        if (suggestions.classList.contains('is-open')) placeSuggestions();
    });
    document.addEventListener('selectionchange', () => {
        if (document.activeElement === textarea) updateCursorStatus();
    });

    textarea.addEventListener('keydown', (event) => {
        const isOpen = suggestions.classList.contains('is-open');
        const modifier = event.ctrlKey || event.metaKey;

        if (modifier && event.key.toLowerCase() === 'f') {
            event.preventDefault();
            openSearch();
            return;
        }

        if (modifier && event.code === 'Slash') {
            event.preventDefault();
            toggleComment();
            return;
        }

        if (modifier && event.code === 'Space') {
            event.preventDefault();
            showSuggestions(true);
            return;
        }

        if (isOpen && event.key === 'ArrowDown') {
            event.preventDefault();
            setActiveItem(activeIndex + 1);
        } else if (isOpen && event.key === 'ArrowUp') {
            event.preventDefault();
            setActiveItem(activeIndex - 1);
        } else if (isOpen && (event.key === 'Enter' || event.key === 'Tab')) {
            event.preventDefault();
            acceptSuggestion(currentItems[activeIndex]);
        } else if (isOpen && event.key === 'Escape') {
            event.preventDefault();
            closeSuggestions();
        } else if (Object.prototype.hasOwnProperty.call({ '(': ')', '[': ']', '{': '}', '"': '"', "'": "'" }, event.key)) {
            event.preventDefault();
            const closing = { '(': ')', '[': ']', '{': '}', '"': '"', "'": "'" }[event.key];
            insertPair(event.key, closing);
        } else if ([')', ']', '}', '"', "'"].includes(event.key) && textarea.value[textarea.selectionStart] === event.key) {
            event.preventDefault();
            textarea.setSelectionRange(textarea.selectionStart + 1, textarea.selectionStart + 1);
        } else if (event.key === 'Tab') {
            event.preventDefault();
            indentSelection();
        } else if (event.key === 'Backspace' && textarea.selectionStart === textarea.selectionEnd) {
            const cursor = textarea.selectionStart;
            const pairs = { '(': ')', '[': ']', '{': '}', '"': '"', "'": "'" };
            if (pairs[textarea.value[cursor - 1]] === textarea.value[cursor]) {
                event.preventDefault();
                textarea.setRangeText('', cursor - 1, cursor + 1);
                textarea.setSelectionRange(cursor - 1, cursor - 1);
                textarea.dispatchEvent(new Event('input', { bubbles: true }));
            }
        } else if (event.key === 'Enter') {
            const beforeCursor = textarea.value.slice(0, textarea.selectionStart);
            const currentLine = beforeCursor.slice(beforeCursor.lastIndexOf('\n') + 1);
            const indentation = currentLine.match(/^\s*/)[0];
            const extraIndent = /(:|{$)/.test(currentLine.trimEnd()) ? '    ' : '';
            event.preventDefault();
            const isEmptyBlock = currentLine.trimEnd().endsWith('{')
                && textarea.value.slice(textarea.selectionEnd).startsWith('}');
            const insertion = isEmptyBlock
                ? `\n${indentation}    \n${indentation}`
                : `\n${indentation}${extraIndent}`;
            const cursor = textarea.selectionStart + (isEmptyBlock ? `\n${indentation}    `.length : insertion.length);
            textarea.setRangeText(insertion, textarea.selectionStart, textarea.selectionEnd);
            textarea.setSelectionRange(cursor, cursor);
            textarea.dispatchEvent(new Event('input', { bubbles: true }));
        }
    });

    languageSelect.addEventListener('change', () => {
        closeSuggestions();
        editor.querySelectorAll('[data-editor-language], [data-status-language]').forEach((label) => {
            label.textContent = languageLabel();
        });
        renderEditor();
        updateSearchMatches();
    });

    renderEditor();
    updateSearchMatches();
    editor.classList.add('is-enhanced');
})();
