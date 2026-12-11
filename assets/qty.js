// Quantity steppers: <div class="qty" data-qty> with two [data-step] buttons and a number input.
document.querySelectorAll('[data-qty]').forEach(function (box) {
    const input = box.querySelector('input');
    const min = Number(input.min) || 1;
    const max = Number(input.max) || 10;
    const dec = box.querySelector('[data-step="-1"]');
    const inc = box.querySelector('[data-step="1"]');

    function set(value) {
        const n = Math.min(max, Math.max(min, Math.round(Number(value)) || min));
        input.value = n;
        dec.disabled = n <= min;
        inc.disabled = n >= max;
        input.dispatchEvent(new CustomEvent('qtychange', { bubbles: true, detail: n }));
    }

    box.querySelectorAll('[data-step]').forEach(function (btn) {
        btn.addEventListener('click', function () { set(Number(input.value) + Number(btn.dataset.step)); });
    });
    input.addEventListener('change', function () { set(input.value); });
    set(input.value);
});
