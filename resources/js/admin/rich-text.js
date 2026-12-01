/**
 * A small formatting editor over a textarea. The server cleans the HTML before saving,
 * so only headings, paragraphs, lists, bold, italic and links are kept.
 */
export default () => ({
    html: false, // show the raw HTML instead of the editor
    ready: false,

    init() {
        document.execCommand('defaultParagraphSeparator', false, 'p');
        this.ready = true;
    },

    command(name, value = null) {
        this.$refs.editor.focus();
        document.execCommand(name, false, value);
        this.sync();
    },

    link() {
        const url = window.prompt('Link address, for example https://…, /contact-us or mailto:name@example.com');
        if (url) this.command('createLink', url);
    },

    sync() {
        this.$refs.source.value = this.$refs.editor.innerHTML;
    },

    toggle() {
        if (this.html) this.$refs.editor.innerHTML = this.$refs.source.value;
        this.html = !this.html;
    },

    paste(event) {
        // Paste plain text so formatting from documents and web pages is not carried in.
        document.execCommand('insertText', false, event.clipboardData.getData('text/plain'));
        this.sync();
    },
});
