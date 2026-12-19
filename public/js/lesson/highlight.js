// Optional syntax-highlighting layer behind the real textarea.
// Every token is written with textContent, never innerHTML, so student code can never inject HTML.

const TOKEN_PATTERN = /(\/\/[^\n]*)|("[^"\n]*"|'[^'\n]*')|\b(function|return|let|const|var|if|else|for|while|true|false)\b|(\b\d+\b)|(\b\w+(?=\())/g;
const TOKEN_CLASSES = ["comment", "string", "keyword", "number", "call"];

export function createHighlighter({ editor, highlight, lines }) {
    function followScroll() {
        highlight.scrollTop = lines.scrollTop = editor.scrollTop;
        highlight.scrollLeft = editor.scrollLeft;
    }

    function drawCode() {
        const source = editor.value;
        lines.textContent = source.split("\n").map((_, index) => index + 1).join("\n");

        const fragment = document.createDocumentFragment();
        let position = 0;

        for (const match of source.matchAll(TOKEN_PATTERN)) {
            fragment.append(source.slice(position, match.index));
            const token = document.createElement("span");
            const groupIndex = match.slice(1).findIndex((group) => group !== undefined);
            token.className = TOKEN_CLASSES[groupIndex];
            token.textContent = match[0];
            fragment.append(token);
            position = match.index + match[0].length;
        }

        // Trailing newline keeps the pre element the same height as the textarea.
        fragment.append(source.slice(position) + "\n");
        highlight.replaceChildren(fragment);
        editor.classList.add("colored");
        followScroll();
    }

    return { drawCode, followScroll };
}
