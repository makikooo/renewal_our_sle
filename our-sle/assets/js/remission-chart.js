'use strict'

/*******************************************
 * 寛解アンケートの円グラフ（page-remission.php）
 *
 * 以前はページの中に直接書いていたが、
 * セキュリティ設定（CSP）でページ内のプログラムを
 * 禁止しているため、このファイルに分けた。
 * Chart.js は functions.php で先に読み込む。
 *******************************************/

;(function () {
  var ctx = document.getElementById('myPieChart')
  if (!ctx || typeof Chart === 'undefined') {
    return
  }
  new Chart(ctx, {
    type: 'pie', // 円グラフを使用
    data: {
      labels: ['なっている', 'なっていない'],
      datasets: [
        {
          backgroundColor: ['#00B900', '#B5E1FF'],
          data: [16, 17],
        },
      ],
    },
    options: {},
  })
})()
