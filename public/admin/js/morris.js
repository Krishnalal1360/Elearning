$(function (e) {
  'use strict';
  new Morris.Area({
    element: 'morrisBar1',
    data: [
      { x: '2013-03-30 22:00:00', y: 0, z: 6 },
      { x: '2013-03-31 00:00:00', y: 3, z: 0 },
      { x: '2013-03-31 02:00:00', y: 3, z: 6 },
      { x: '2013-03-31 04:00:00', y: 2, z: 4 },
    ],
    xkey: 'x',
    ykeys: ['y', 'z'],
    labels: ['Series A', 'Series B'],
    lineColors: ['#6963ff', '#ff2b88'],
    lineWidth: 1,
    fillOpacity: 0.5,
    gridTextSize: 11,
    hideHover: 'auto',
    resize: true,
  });
});
/*---- morrisBar2----*/
$(function (e) {
  'use strict';
  /*new Morris.Area({
    element: 'morrisBar2',
    data: [
      {x: "2019-6", y: "0"},
      {x: "2019-7", y: "0"},
      {x: "2019-8", y: "0"},
      {x: "2019-9", y: "0"},
      {x: "2019-10", y: "0"},
      {x: "2019-11", y: "0"},
      {x: "2019-12", y: "0"},
      {x: "2020-1", y: "0"},
      {x: "2020-2", y: "0"},
      {x: "2020-3", y: "100.00"},
      {x: "2020-4", y: "0"},
      {x: "2020-5", y: "320.00"},
    ],
    xkey: ['x'],
    ykeys: ['y'],
    lineColors: ['#FF7249'],
    labels: ['Y'],
  }).on('click', function (i, row) {
    console.log(i, row);
  });*/

  /*---- morrisBar8----*/
  
});
$(function (e) {
  'use strict';
  /*---- morrisBar Top Product----*/
  new Morris.Donut({
    element: 'morrisBar-top-product',
    data: [
      { value: 30, label: 'Orders1' },
      { value: 35, label: 'Orders2' },
      { value: 20, label: 'Orders3' },
      { value: 15, label: 'Orders4' },
    ],
    colors: ['#20BE77', '#103A92', '#FF9F29', '#E52222'],
    formatter: function (x) {
      return x + '%';
    },
  }).on('click', function (i, row) {
    console.log(i, row);
  });
});
