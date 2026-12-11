import TomSelect from 'tom-select';

function initTfSelectSearch() {
    const direction = document.documentElement.getAttribute('dir') === 'rtl' ? 'rtl' : 'ltr';

    document.querySelectorAll('select.tf-select-search').forEach((el) => {
        if (el.tomselect) {
            return;
        }

        new TomSelect(el, {
            allowEmptyOption: true,
            create: false,
            maxOptions: null,
            direction,
            plugins: ['dropdown_input'],
            dropdownInput: true,
            hideSelected: false,
            closeAfterSelect: true,
            controlInput: null,
        });
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initTfSelectSearch);
} else {
    initTfSelectSearch();
}