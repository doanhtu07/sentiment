<div id="30-day-chart" class="w-100" style="aspect-ratio: 4/1;"></div>

<script type="text/javascript">
    (() => {
        const valueArray = @json($metrics->pluck('value'));
        const labelArray = @json($metrics->pluck('key'));

        // Initialize the echarts instance based on the prepared dom
        const myChart = echarts.init(document.getElementById('30-day-chart'))

        const labelTop = {
            position: 'top',
        }

        const labelBottom = {
            position: 'bottom',
        }

        // Specify the configuration items and data for the chart
        const option = {
            tooltip: {},
            legend: {},
            grid: {
                top: 20,
                bottom: 30,
                left: 0,
                right: 0,
            },
            xAxis: {
                type: 'category',
                data: labelArray.map(date => date.toString().slice(8)),
            },
            yAxis: {
                type: 'value',
                splitLine: {
                    lineStyle: {
                        type: 'dashed',
                    },
                },
            },
            series: [
                {
                    type: 'bar',
                    data: valueArray.map(val => ({
                        value: val,
                        label: val >= 0 ? labelTop : labelBottom,
                    })),
                    itemStyle: {
                        color: function (params) {
                            const value = params.value
                            const HIGH_THRESHOLD = 4
                            const LOW_THRESHOLD = -4

                            if (value >= HIGH_THRESHOLD) {
                                return 'hsl(120, 90%, 35%)'
                            } else if (value <= LOW_THRESHOLD) {
                                return 'hsl(0, 100%, 50%)'
                            } else {
                                return 'hsl(200, 100%, 40%)'
                            }
                        },
                    },
                },
            ],
        }

        // Display the chart using the configuration items and data just specified.
        myChart.setOption(option)
    })();
</script>
