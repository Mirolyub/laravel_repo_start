export default (cfg = {}) => ({
    chart: null,
    init() {
        // Chart.js грузим лениво, только на страницах с графиком
        import('chart.js/auto').then(({ default: Chart }) => {
            const canvas = this.$refs.canvas;
            if (!canvas) return;
            this.chart = new Chart(canvas, cfg);
        });
    },
    destroy() { this.chart?.destroy(); },
});