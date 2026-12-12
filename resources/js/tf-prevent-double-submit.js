// منع الضغط المتكرر على أزرار الحفظ والحذف في نماذج لوحة التحكم.
const pendingForms = new Map();

function restoreForm(form) {
    const state = pendingForms.get(form);

    if (!state) {
        return;
    }

    state.buttons.forEach(({ button, html, disabled }) => {
        button.innerHTML = html;
        button.disabled = disabled;
    });

    state.submitValue?.remove();
    form.removeAttribute("aria-busy");
    pendingForms.delete(form);
}

document.addEventListener("submit", (event) => {
    const form = event.target;

    if (!(form instanceof HTMLFormElement)
        || !form.closest(".tf-content")
        || form.method.toLowerCase() !== "post"
        || event.defaultPrevented) {
        return;
    }

    if (pendingForms.has(form)) {
        event.preventDefault();
        return;
    }

    const submitter = event.submitter;
    const buttons = Array.from(form.elements)
        .filter((button) => button instanceof HTMLButtonElement && button.type === "submit")
        .map((button) => ({ button, html: button.innerHTML, disabled: button.disabled }));

    let submitValue = null;

    if (submitter instanceof HTMLButtonElement && submitter.name) {
        submitValue = document.createElement("input");
        submitValue.type = "hidden";
        submitValue.name = submitter.name;
        submitValue.value = submitter.value;
        form.appendChild(submitValue);
    }

    pendingForms.set(form, { buttons, submitValue });
    form.setAttribute("aria-busy", "true");

    buttons.forEach(({ button }) => {
        button.disabled = true;
    });

    if (submitter instanceof HTMLButtonElement) {
        const content = form.closest(".tf-content");
        const methodInput = form.querySelector('input[name="_method"]');
        const method = (methodInput?.value || form.method || "post").toLowerCase();
        const isDelete =
            method === "delete"
            || submitter.classList.contains("tf-btn--danger");

        submitter.textContent = isDelete
            ? (content?.dataset.deletingLabel || content?.dataset.savingLabel)
            : content?.dataset.savingLabel;
    }

    queueMicrotask(() => {
        if (event.defaultPrevented) {
            restoreForm(form);
        }
    });
});

window.addEventListener("pageshow", () => {
    pendingForms.forEach((state, form) => restoreForm(form));
});
