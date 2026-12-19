/**
 * 気圧変動予測ページ（page-kiatu.php）
 * 天気データは、このサイトのサーバー（/wp-json/oursle/v1/pressure）から受け取る。
 * API キーはサーバーの中だけで使い、ブラウザには渡さない。
 */
(function () {
  'use strict';

  var chart = null;
  var app = document.getElementById('kiatu-search');
  if (!app) {
    return;
  }
  var endpoint = app.getAttribute('data-endpoint');

  function $(id) {
    return document.getElementById(id);
  }

  function showError(message) {
    $('error').textContent = message;
    $('error').hidden = false;
  }

  async function fetchWeatherData() {
    var cityName = $('cityName').value.trim();
    if (!cityName) {
      showError('都市名を入力してください。');
      return;
    }
    if (cityName.length > 40) {
      showError('都市名は40文字までで入力してください。');
      return;
    }

    var fetchBtn = $('fetchBtn');
    $('loading').hidden = false;
    $('error').hidden = true;
    $('stats').hidden = true;
    $('chartContainer').hidden = true;
    fetchBtn.disabled = true;

    try {
      var url = endpoint + (endpoint.indexOf('?') === -1 ? '?' : '&') + 'city=' + encodeURIComponent(cityName);
      var response = await fetch(url, { credentials: 'same-origin' });
      var data = await response.json().catch(function () { return null; });

      if (!response.ok || !data || !Array.isArray(data.points)) {
        var msg = data && typeof data.message === 'string' ? data.message : '今は気圧データを取得できません。時間をおいて試してください。';
        throw new Error(msg);
      }

      var pressureData = data.points.map(function (item) {
        return {
          time: new Date(item.dt * 1000),
          pressure: Number(item.pressure),
          temp: item.temp === null ? null : Number(item.temp),
          humidity: item.humidity,
          weather: String(item.weather || '')
        };
      });

      var pressures = pressureData.map(function (d) { return d.pressure; });
      var half = Math.floor(pressures.length / 2);
      var avg = function (a) { return a.reduce(function (x, y) { return x + y; }, 0) / a.length; };
      var trend = avg(pressures.slice(half)) - avg(pressures.slice(0, half));

      updateStats(pressures[0], Math.max.apply(null, pressures), Math.min.apply(null, pressures), trend);
      // グラフは、表示されている箱の中でないと大きさを正しく測れないので、先に見せる
      $('stats').hidden = false;
      $('chartContainer').hidden = false;
      createChart(pressureData, String(data.name || cityName));
    } catch (err) {
      showError(err.message);
    } finally {
      $('loading').hidden = true;
      fetchBtn.disabled = false;
    }
  }

  function updateStats(current, max, min, trend) {
    $('currentPressure').textContent = current.toFixed(1);
    $('maxPressure').textContent = max.toFixed(1);
    $('minPressure').textContent = min.toFixed(1);

    var trendElement = $('pressureTrend');
    var trendIcon = trendElement.querySelector('.trend-icon');
    var trendValue = trendElement.querySelector('.trend-text');

    trendElement.classList.remove('is-up', 'is-down', 'is-flat');
    if (trend > 1) {
      trendIcon.textContent = '📈';
      trendValue.textContent = '上がる';
      trendElement.classList.add('is-up');
    } else if (trend < -1) {
      trendIcon.textContent = '📉';
      trendValue.textContent = '下がる';
      trendElement.classList.add('is-down');
    } else {
      trendIcon.textContent = '➡️';
      trendValue.textContent = 'あまり変わらない';
      trendElement.classList.add('is-flat');
    }
  }

  function createChart(data, placeName) {
    var ctx = $('pressureChart').getContext('2d');
    if (chart) {
      chart.destroy();
    }

    var labels = data.map(function (d) {
      return d.time.toLocaleString('ja-JP', { month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' });
    });
    var pressures = data.map(function (d) { return d.pressure; });

    // 前の時間から5hPa以上変わった点はオレンジ色にする（サイトの色）
    var pointColors = pressures.map(function (p, i) {
      return i > 0 && Math.abs(p - pressures[i - 1]) >= 5 ? '#FD5000' : '#71936D';
    });
    var fontColor = '#6C3B01';

    chart = new Chart(ctx, {
      type: 'line',
      data: {
        labels: labels,
        datasets: [{
          label: '気圧 (hPa)',
          data: pressures,
          borderColor: '#71936D',
          backgroundColor: 'rgba(181, 225, 255, 0.35)',
          borderWidth: 3,
          fill: true,
          tension: 0.4,
          pointBackgroundColor: pointColors,
          pointBorderColor: '#fff',
          pointBorderWidth: 2,
          pointRadius: 5,
          pointHoverRadius: 8
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          title: {
            display: true,
            text: placeName + '　5日間の気圧の予報',
            font: { size: 16, weight: 'bold' },
            color: fontColor
          },
          legend: { display: false },
          tooltip: {
            backgroundColor: 'rgba(0, 0, 0, 0.8)',
            titleColor: '#fff',
            bodyColor: '#fff',
            borderColor: '#71936D',
            borderWidth: 1,
            callbacks: {
              label: function (context) {
                var d = data[context.dataIndex];
                var result = ['気圧: ' + d.pressure + ' hPa'];
                if (d.temp !== null) { result.push('気温: ' + d.temp.toFixed(1) + '°C'); }
                if (d.humidity !== null) { result.push('湿度: ' + d.humidity + '%'); }
                if (d.weather) { result.push('天気: ' + d.weather); }
                if (context.dataIndex > 0) {
                  var diff = d.pressure - data[context.dataIndex - 1].pressure;
                  result.push('変動: ' + (diff > 0 ? '+' + diff.toFixed(1) : diff.toFixed(1)) + ' hPa');
                  if (Math.abs(diff) >= 5) { result.push('⚠️ 大きな変動'); }
                }
                return result;
              }
            }
          }
        },
        scales: {
          y: {
            beginAtZero: false,
            grid: { color: 'rgba(0, 0, 0, 0.1)' },
            ticks: { color: fontColor, callback: function (value) { return value + ' hPa'; } }
          },
          x: {
            grid: { color: 'rgba(0, 0, 0, 0.1)' },
            ticks: { color: fontColor, maxRotation: 45, autoSkip: true, maxTicksLimit: 10 }
          }
        },
        interaction: { intersect: false, mode: 'index' }
      }
    });
  }

  $('fetchBtn').addEventListener('click', fetchWeatherData);
  $('cityName').addEventListener('keydown', function (e) {
    if (e.key === 'Enter') {
      fetchWeatherData();
    }
  });
})();
