// Стандартный bootstrap axios опускаем — проект не SPA и не шлёт XHR «внутри».
// Оставляем только CSRF-обёртку для потенциальных fetch.

export function csrf() {
    const token = document.querySelector('meta[name="csrf-token"]')?.content;
    return token ? { 'X-CSRF-TOKEN': token } : {};
}