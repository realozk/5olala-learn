// An optional visual layer. The textarea remains the only editable control.
// Highlight common beginner syntax without inserting HTML from student code.
const highlight = document.querySelector("#highlight");

function followScroll() {
    highlight.scrollTop = lines.scrollTop = editor.scrollTop;
    highlight.scrollLeft = editor.scrollLeft;
}

function drawCode() {
    const source = editor.value;
    lines.textContent = source.split("\n").map((_, i) => i + 1).join("\n");
    const pattern = /(\/\/[^\n]*)|("[^"\n]*"|'[^'\n]*')|\b(function|return|let|const|var|if|else|for|while|true|false)\b|(\b\d+\b)|(\b\w+(?=\())/g;
    const colors = ["comment", "string", "keyword", "number", "call"];
    const fragment = document.createDocumentFragment();
    let position = 0;
    for (const match of source.matchAll(pattern)) {
        fragment.append(source.slice(position, match.index));
        const token = document.createElement("span");
        token.className = colors[match.slice(1).findIndex(group => group !== undefined)];
        token.textContent = match[0];
        fragment.append(token);
        position = match.index + match[0].length;
    }
    fragment.append(source.slice(position) + "\n");
    highlight.replaceChildren(fragment);
    editor.classList.add("colored");
    followScroll();
}
