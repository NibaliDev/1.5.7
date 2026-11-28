let lastExpr = null;

export function draw(expr) {
    lastExpr = expr;

    const container = document.querySelector('.controls');
    const size = Math.min(500, container.clientWidth);

    functionPlot({
        target: '#plot',
        width: size,
        height: size,
        grid: true,
        tip: { xLine: true, yLine: true },
        yAxis: { domain: [-10, 10] },
        xAxis: { domain: [-10, 10] },
        data: [{ fn: expr, color: '#2563eb' }]
    });
}

window.addEventListener('resize', () => {
    if (lastExpr) draw(lastExpr);
})
