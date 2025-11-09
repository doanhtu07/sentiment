<div id="sentiment-breakdown" class="w-100" style="aspect-ratio: 3/2;"></div>

<script type="module">
  const chart = echarts.init(document.getElementById('sentiment-breakdown'))

  const option = {
    color: ['hsl(120, 90%, 35%)', 'hsl(200, 100%, 40%)', 'hsl(0, 100%, 50%)'],
    tooltip: {
      trigger: 'item',
    },
    grid: {
      top: 0,
    },
    legend: {
      bottom: 0,
      left: 'center'
    },
    series: [
      {
        type: 'pie',
        radius: ['30%', '70%'],
        padAngle: 3,
        itemStyle: {
          borderRadius: 3,
        },
        label: {
          formatter: '{c}',
          position: 'inside'
        },
        data: [
          { name: 'Positives', value: 1048 },
          { name: 'Neutrals', value: 735 },
          { name: 'Negatives', value: 580 },
        ],
      },
    ],
  }

  chart.setOption(option)
</script>