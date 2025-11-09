<div id="30-day-v2-chart" class="w-100" style="aspect-ratio: 4/1;"></div>

<script type="text/javascript">
    (() => {
        const averageValueArray = @json($metrics->pluck('value'));
        const positiveValueArray = @json($positiveMetrics->pluck('value'));
        const negativeValueArray = @json($negativeMetrics->pluck('value'));
        const neutralValueArray = @json($neutralMetrics->pluck('value'));
        const labelArray = @json($metrics->pluck('key'));

        const greenColor = 'hsl(120, 90%, 35%)';
        const redColor = 'hsl(0, 100%, 50%)';
        const blueColor = 'hsl(200, 100%, 40%)';
        const darkGrayColor = '#6a0dad';

        // Initialize the echarts instance based on the prepared dom
        const myChartV2 = echarts.init(document.getElementById('30-day-v2-chart'))

        const labelTop = {
            position: 'top',
        }

        const labelBottom = {
            position: 'bottom',
        }

        // Specify the configuration items and data for the chart
        const option = {
            tooltip: {},
            legend: {
                top: 0,
                left: 'center',
            },
            grid: {
                top: 60,
                bottom: 30,
                left: 0,
                right: 0,
            },
            xAxis: {
                type: 'category',
                data: labelArray.map(date => date.toString().slice(8)),
            },
            yAxis: [
                {
                    type: 'value',
                    name: 'No of Posts',
                    position: 'left',
                    nameLocation: 'middle',
                    nameRotate: 90,
                    nameGap: -20,
                    splitLine: {
                        lineStyle: {
                            type: 'dashed',
                        },
                    },
                },
                {
                    type: 'value',
                    name: 'Average Sentiment Score',
                    position: 'right',
                    nameLocation: 'middle',
                    nameRotate: -90,
                    nameGap: 20,
                    splitLine: {
                        lineStyle: {
                            type: 'dashed',
                        },
                    },
                }
            ],
            series: [
                // Stack number of posts
                {
                    name: 'Positive',
                    type: 'bar',
                    stack: 'posts', // all bars with the same stack name will stack
                    data: positiveValueArray,
                    itemStyle: {color: greenColor}
                },
                {
                    name: 'Neutral',
                    type: 'bar',
                    stack: 'posts',
                    data: neutralValueArray,
                    itemStyle: {color: blueColor}
                },
                {
                    name: 'Negative',
                    type: 'bar',
                    stack: 'posts',
                    data: negativeValueArray,
                    itemStyle: {color: redColor}
                },

                // Average sentiment line
                {
                    name: 'Average Sentiment',
                    type: 'line',
                    yAxisIndex: 1, // use the right y-axis
                    data: averageValueArray,
                    lineStyle: {color: darkGrayColor},
                    symbol: 'circle',
                    symbolSize: 10,
                    itemStyle: {
                        color: darkGrayColor
                    }
                }
            ],
        }

        // Display the chart using the configuration items and data just specified.
        myChartV2.setOption(option)
    })()
</script>
