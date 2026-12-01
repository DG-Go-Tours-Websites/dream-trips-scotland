/**
 * The quote pop-up. Any button can open it with:
 *   $dispatch('open-enquiry', { form: 'Package quote', packageId: 1, packageName: '…' })
 */
export default (initiallyOpen = false, initial = {}) => ({
    open: initiallyOpen,
    form: initial.form || 'Header quote',
    packageId: initial.packageId || '',
    packageName: initial.packageName || '',

    show(detail = {}) {
        this.form = detail.form || 'Header quote';
        this.packageId = detail.packageId || '';
        this.packageName = detail.packageName || '';
        this.open = true;
    },

    close() {
        this.open = false;
    },
});
