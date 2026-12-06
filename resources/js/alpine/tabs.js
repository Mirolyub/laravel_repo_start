export default (initial = null) => ({
    current: initial,
    set(name) { this.current = name; },
    is(name) { return this.current === name; },
});