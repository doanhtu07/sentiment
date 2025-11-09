<div id="overall-sentiment" class="w-100 mt-4" style="aspect-ratio: 1.1/1; margin-bottom: -100px;"></div>

<script type="module">
  const chart = echarts.init(document.getElementById('overall-sentiment'))

  // Specify the configuration items and data for the chart
  const option = {
    grid: {
      top: 0,
      bottom: 0,
      left: 0,
      right: 0,
    },
    series: [
      {
        type: 'gauge',
        startAngle: 165,
        endAngle: 15,
        min: -10,
        max: 10,

        axisLabel: {
          color: 'inherit',
          distance: -40,
          fontSize: 20,
          rotate: 'tangential',
          formatter (value) {
            if ([-10, -4, 0, 4, 3, 7, 10].includes(value)) {
              return value
            }

            return ''
          },
        },

        axisLine: {
          lineStyle: {
            width: 40,
            color: [
              [0.3, 'hsl(0, 100%, 50%)'],
              [0.7, 'hsl(200, 100%, 40%)'],
              [1, 'hsl(120, 90%, 35%)'],
            ],
          },
        },

        pointer: {
          length: '95%',
          itemStyle: {
            color: 'black',
          },
        },

        axisTick: {
          show: false,
          distance: -30,
          length: 30,
          lineStyle: {
            color: '#fff',
            width: 3,
          },
        },

        splitLine: {
          show: false,
        },

        detail: {
          valueAnimation: true,
          formatter: 'Sentiment: {value}',
          color: 'inherit',
          fontSize: 22,
        },

        data: [
          {
            value: {{ $todaySentiment->value }},
          },
        ],
      },
    ],
  }

  chart.setOption(option)
</script>