export function draw(expr) {
    console.log("Plotting: ", expr);

    functionPlot({
    target: '#plot',
    width: 300,
    height: 300,
    grid: true,
    tip: {
    xLine: true,
    yLine: true,
    },
    yAxis: { domain: [-10, 10] },
    xAxis: { domain: [-10, 10] },
    data: [
    {
        fn: expr,
        color: '#2563eb'
    }
    ]
});
}
