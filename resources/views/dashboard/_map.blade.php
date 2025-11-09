<div id="map-chart" style="width:100%;height:650px;"></div>
<div id="map-chart-error" class="p-3 text-danger small d-none"></div>

<script type="module">
  const chartDom = document.getElementById('map-chart')
  const myChart = echarts.init(chartDom)
  const errorBox = document.getElementById('map-chart-error')
  myChart.showLoading()

  // Keep remote map load (geometry), but sentiment values are hard coded below.
  fetch('https://fastly.jsdelivr.net/gh/apache/echarts-website@asf-site/examples/data/asset/geo/USA.json')
    .then(r => {
      if (! r.ok) throw new Error('HTTP ' + r.status)
      return r.json()
    })
    .then(usaJson => {
      myChart.hideLoading()

      echarts.registerMap('USA', usaJson, {
        Alaska: { left: -131, top: 25, width: 15 },
        Hawaii: { left: -110, top: 28, width: 5 },
        'Puerto Rico': { left: -76, top: 26, width: 2 },
      })

      // Hard-coded sentiment values (-10 .. 10). Adjust as needed.
      const sentimentData = [
        { name: 'Alabama', value: -3 },
        { name: 'Alaska', value: 2 },
        { name: 'Arizona', value: 5 },
        { name: 'Arkansas', value: -1 },
        { name: 'California', value: -8 },
        { name: 'Colorado', value: 4 },
        { name: 'Connecticut', value: 3 },
        { name: 'Delaware', value: 1 },
        { name: 'District of Columbia', value: -2 },
        { name: 'Florida', value: -6 },
        { name: 'Georgia', value: 0 },
        { name: 'Hawaii', value: 7 },
        { name: 'Idaho', value: 2 },
        { name: 'Illinois', value: -5 },
        { name: 'Indiana', value: 1 },
        { name: 'Iowa', value: 3 },
        { name: 'Kansas', value: 2 },
        { name: 'Kentucky', value: -1 },
        { name: 'Louisiana', value: -4 },
        { name: 'Maine', value: 6 },
        { name: 'Maryland', value: 0 },
        { name: 'Massachusetts', value: 5 },
        { name: 'Michigan', value: -2 },
        { name: 'Minnesota', value: 4 },
        { name: 'Mississippi', value: -3 },
        { name: 'Missouri', value: 0 },
        { name: 'Montana', value: 3 },
        { name: 'Nebraska', value: 2 },
        { name: 'Nevada', value: -7 },
        { name: 'New Hampshire', value: 6 },
        { name: 'New Jersey', value: -4 },
        { name: 'New Mexico', value: 1 },
        { name: 'New York', value: -9 },
        { name: 'North Carolina', value: 2 },
        { name: 'North Dakota', value: 3 },
        { name: 'Ohio', value: -1 },
        { name: 'Oklahoma', value: 1 },
        { name: 'Oregon', value: 5 },
        { name: 'Pennsylvania', value: -2 },
        { name: 'Rhode Island', value: 6 },
        { name: 'South Carolina', value: 2 },
        { name: 'South Dakota', value: 3 },
        { name: 'Tennessee', value: 1 },
        { name: 'Texas', value: -7 },
        { name: 'Utah', value: 4 },
        { name: 'Vermont', value: 8 },
        { name: 'Virginia', value: 0 },
        { name: 'Washington', value: 5 },
        { name: 'West Virginia', value: -1 },
        { name: 'Wisconsin', value: 2 },
        { name: 'Wyoming', value: 4 },
        { name: 'Puerto Rico', value: -3 },
      ]

      const option = {
        tooltip: {
          trigger: 'item',
          formatter: p => `${p.name}<br/>Sentiment: ${p.value}`,
        },
        visualMap: {
          left: 'right',
          min: -10,
          max: 10,
          text: ['Positive', 'Negative'],
          calculable: true,
          inRange: {
            color: [
              '#ff0000',
              '#b177f8',
              '#8372f3',
              '#26aeff',
              '#00ffa6',
              '#00a428',
            ],
          },
        },
        toolbox: {
          show: true,
          left: 'left',
          top: 'top',
          feature: { dataView: { readOnly: false }, restore: {}, saveAsImage: {} },
        },
        series: [{
          name: 'Sentiment',
          type: 'map',
          map: 'USA',
          roam: true,
          emphasis: { label: { show: true } },
          data: sentimentData,
        }],
      }

      myChart.setOption(option)
    })
    .catch(err => {
      myChart.hideLoading()
      errorBox.classList.remove('d-none')
      errorBox.textContent = 'Failed to load map JSON: ' + err.message
      console.error(err)
    })

  window.addEventListener('resize', () => myChart.resize())
</script>