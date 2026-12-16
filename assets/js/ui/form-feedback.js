export function setFormMessage(element, message, kind = 'error') {
    if (!element) return;
    element.textContent = message;
    element.className = `form-message is-${kind}`;
    element.hidden = false;
}
