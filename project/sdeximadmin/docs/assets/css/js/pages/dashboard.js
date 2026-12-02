/*
 * Author: Abdullah A Almsaeed
 * Date: 4 Jan 2014
 * Description:
 *      This is a demo file used only for the main dashboard (index.html)
 **/

/* global moment:false, Chart:false, Sparkline:false */

$(function () {
  'use strict'

  // Make the dashboard widgets sortable Using jquery UI
  $('.connectedSortable').sortable({
    placeholder: 'sort-highlight',
    connectWith: '.connectedSortable',
    handle: '.card-header, .nav-tabs',
    forcePlaceholderSize: true,
    zIndex: 999999
  })
  $('.connectedSortable .card-header').css('cursor', 'move')

  // jQuery UI sortable for the todo list
  $('.todo-list').sortable({
    placeholder: 'sort-highlight',
    handle: '.handle',
    forcePlaceholderSize: true,
    zIndex: 999999
  })

  // bootstrap WYSIHTML5 - text editor
  $('.textarea').summernote()

  $('.daterange').daterangepicker({
    ranges: {
      Today: [moment(), moment()],
      Yesterday: [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
      'Last 7 Days': [moment().subtract(6, 'days'), moment()],
      'Last 30 Days': [moment().subtract(29, 'days'), moment()],
      'This Month': [moment().startOf('month'), moment().endOf('month')],
      'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
    },
    startDate: moment().subtract(29, 'days'),
    endDate: moment()
  }, function (start, end) {
    $('.daterange i').attr('title', 'Range: ' + start.format('MMM D') + ' - ' + end.format('MMM D, YYYY'))
  })

  /* jQueryKnob */
  $('.knob').knob()

  // jvectormap data for US States
  var visitorsData = {
    ca: 1250,
    tx: 980,
    ny: 1120,
    fl: 870,
    il: 640,
    pa: 590,
    oh: 520,
    ga: 480,
    nc: 430,
    mi: 410,
    wa: 670,
    az: 510,
    ma: 530,
    va: 460,
    co: 450,
    nj: 520,
    mo: 380,
    in: 390,
    tn: 400,
    wi: 360,
    mn: 350,
    md: 410,
    la: 330,
    al: 310,
    sc: 340,
    ky: 320,
    or: 430,
    ok: 290,
    ct: 370,
    ut: 360,
    nv: 420,
    ia: 280,
    ar: 270,
    ms: 250,
    ks: 260,
    nm: 240,
    ne: 230,
    wv: 210,
    id: 250,
    hi: 310,
    nh: 260,
    me: 240,
    ri: 220,
    mt: 200,
    de: 230,
    sd: 190,
    nd: 180,
    ak: 170,
    vt: 190,
    wy: 160,
    dc: 490
  }
  // World map by jvectormap
  $('#world-map').vectorMap({
    map: 'usa_en',
    backgroundColor: 'transparent',
    regionStyle: {
      initial: {
        fill: 'rgba(255, 255, 255, 0.7)',
        'fill-opacity': 1,
        stroke: 'rgba(0,0,0,.2)',
        'stroke-width': 1,
        'stroke-opacity': 1
      }
    },
    series: {
      regions: [{
        values: visitorsData,
        scale: ['#ffffff', '#0154ad'],
        normalizeFunction: 'polynomial'
      }]
    },
    onRegionLabelShow: function (e, el, code) {
      if (typeof visitorsData[code] !== 'undefined') {
        el.html(el.html() + ': ' + visitorsData[code] + ' new visitors')
      }
    }
  })

  // Sparkline charts
  var sparkline1 = new Sparkline($('#sparkline-1')[0], { width: 80, height: 50, lineColor: '#92c1dc', endColor: '#ebf4f9' })
  var sparkline2 = new Sparkline($('#sparkline-2')[0], { width: 80, height: 50, lineColor: '#92c1dc', endColor: '#ebf4f9' })
  var sparkline3 = new Sparkline($('#sparkline-3')[0], { width: 80, height: 50, lineColor: '#92c1dc', endColor: '#ebf4f9' })

  sparkline1.draw([1000, 1200, 920, 927, 931, 1027, 819, 930, 1021])
  sparkline2.draw([515, 519, 520, 522, 652, 810, 370, 627, 319, 630, 921])
  sparkline3.draw([15, 19, 20, 22, 33, 27, 31, 27, 19, 30, 21])

  // The Calender
  $('#calendar').datetimepicker({
    format: 'L',
    inline: true
  })

  // Calendar event actions
  $('#btn-view-today').on('click', function () {
    $('#calendar').datetimepicker('date', moment())
  })

  $('#btn-clear-events').on('click', function () {
    localStorage.removeItem('sdexim_calendar_events')
    alert('All calendar events cleared.')
  })

  $('#btn-save-event').on('click', function () {
    var title = $('#event-title').val().trim()
    var date = $('#event-date').val()
    var notes = $('#event-notes').val().trim()

    if (!title) {
      alert('Please enter an event title.')
      return
    }

    var events = JSON.parse(localStorage.getItem('sdexim_calendar_events') || '{}')
    events[date] = { title: title, notes: notes }
    localStorage.setItem('sdexim_calendar_events', JSON.stringify(events))

    $('#modal-add-event').modal('hide')
    $('#event-title').val('')
    $('#event-notes').val('')
    alert('Event saved successfully for ' + date + '!')
  })

  $('#calendar').on('change.datetimepicker', function (e) {
    if (e.date) {
      var dateKey = e.date.format('YYYY-MM-DD')
      var displayDate = e.date.format('DD/MM/YYYY')
      showOrdersForDate(dateKey, displayDate)
    }
  })

  function showOrdersForDate(dateKey, displayDate) {
    var ordersMap = window.DB_CALENDAR_ORDERS || {}
    var orders = ordersMap[dateKey] || []

    $('#modal-order-date-display').text(displayDate)
    var html = ''

    if (orders.length > 0) {
      html += '<div class="alert alert-success mb-3"><i class="fas fa-check-circle mr-2"></i><b>' + orders.length + ' Order(s)</b> found for ' + displayDate + ':</div>'
      html += '<div class="table-responsive"><table class="table table-bordered table-striped table-hover mb-0">'
      html += '<thead class="thead-light"><tr><th>Invoice No</th><th>Customer</th><th>Mobile</th><th>City</th><th>Date</th><th class="text-center">Action</th></tr></thead><tbody>'
      for (var i = 0; i < orders.length; i++) {
        var ord = orders[i]
        html += '<tr>'
        html += '<td><span class="badge badge-info">' + (ord.invoice_no || 'N/A') + '</span></td>'
        html += '<td><b>' + (ord.customer_name || 'N/A') + '</b></td>'
        html += '<td>' + (ord.mobile || '-') + '</td>'
        html += '<td>' + (ord.city || '-') + '</td>'
        html += '<td>' + (ord.date || displayDate) + '</td>'
        html += '<td class="text-center">'
        html += '<a href="download_order.php?Order_Id=' + ord.order_id + '" target="_blank" class="btn btn-xs btn-warning text-white mr-1" title="Download Invoice"><i class="fas fa-download mr-1"></i>Invoice</a>'
        html += '<a href="display_order.php" class="btn btn-xs btn-primary" title="View in List"><i class="fas fa-eye mr-1"></i>View</a>'
        html += '</td>'
        html += '</tr>'
      }
      html += '</tbody></table></div>'
    } else {
      html += '<div class="text-center py-4">'
      html += '<div class="mb-3"><i class="far fa-calendar-times text-muted" style="font-size: 3rem;"></i></div>'
      html += '<h5 class="text-secondary font-weight-bold">No Orders Placed on ' + displayDate + '</h5>'
      html += '<p class="text-muted">No order records were found for this selected date in the system.</p>'
      html += '</div>'
    }

    $('#modal-date-orders-body').html(html)
    $('#modal-date-orders').modal('show')
  }

  // SLIMSCROLL FOR CHAT WIDGET
  $('#chat-box').overlayScrollbars({
    height: '250px'
  })

  /* Chart.js Charts */
  // Sales chart
  var salesChartCanvas = document.getElementById('revenue-chart-canvas').getContext('2d')

  var salesChartData = {
    labels: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
    datasets: [
      {
        label: 'Orders',
        backgroundColor: 'rgba(60,141,188,0.85)',
        borderColor: 'rgba(60,141,188,1)',
        pointRadius: 3,
        pointColor: '#3b8bba',
        pointStrokeColor: 'rgba(60,141,188,1)',
        pointHighlightFill: '#fff',
        pointHighlightStroke: 'rgba(60,141,188,1)',
        data: [28, 48, 40, 32, 65, 45, 75, 68, 85, 92, 78, 96]
      },
      {
        label: 'Order Sales',
        backgroundColor: 'rgba(210, 214, 222, 0.75)',
        borderColor: 'rgba(210, 214, 222, 1)',
        pointRadius: 3,
        pointColor: 'rgba(210, 214, 222, 1)',
        pointStrokeColor: '#c1c7d1',
        pointHighlightFill: '#fff',
        pointHighlightStroke: 'rgba(220,220,220,1)',
        data: [45, 59, 65, 50, 82, 60, 88, 80, 95, 108, 98, 115]
      }
    ]
  }

  var salesChartOptions = {
    maintainAspectRatio: false,
    responsive: true,
    legend: {
      display: true,
      position: 'top'
    },
    scales: {
      xAxes: [{
        gridLines: {
          display: false
        }
      }],
      yAxes: [{
        gridLines: {
          display: true,
          color: 'rgba(0,0,0,0.05)'
        }
      }]
    }
  }

  // This will get the first returned node in the jQuery collection.
  // eslint-disable-next-line no-unused-vars
  var salesChart = new Chart(salesChartCanvas, { // lgtm[js/unused-local-variable]
    type: 'line',
    data: salesChartData,
    options: salesChartOptions
  })

  // Donut Chart
  var pieChartCanvas = $('#sales-chart-canvas').get(0).getContext('2d')
  var pieData = {
    labels: [
      'Instore Sales',
      'Download Sales',
      'Mail-Order Sales'
    ],
    datasets: [
      {
        data: [30, 12, 20],
        backgroundColor: ['#f56954', '#00a65a', '#f39c12']
      }
    ]
  }
  var pieOptions = {
    legend: {
      display: false
    },
    maintainAspectRatio: false,
    responsive: true
  }
  // Create pie or douhnut chart
  // You can switch between pie and douhnut using the method below.
  // eslint-disable-next-line no-unused-vars
  var pieChart = new Chart(pieChartCanvas, { // lgtm[js/unused-local-variable]
    type: 'doughnut',
    data: pieData,
    options: pieOptions
  })

  // Sales graph chart
  var salesGraphChartCanvas = $('#line-chart').get(0).getContext('2d')
  // $('#revenue-chart').get(0).getContext('2d');

  var salesGraphChartData = {
    labels: ['2024 Q3', '2024 Q4', '2025 Q1', '2025 Q2', '2025 Q3', '2025 Q4', '2026 Q1', '2026 Q2', '2026 Q3', '2026 Q4'],
    datasets: [
      {
        label: 'Sales Revenue',
        fill: false,
        borderWidth: 2.5,
        lineTension: 0.15,
        spanGaps: true,
        borderColor: '#ffffff',
        pointRadius: 4,
        pointHoverRadius: 7,
        pointColor: '#ffffff',
        pointBackgroundColor: '#ffffff',
        data: [3600, 4900, 6200, 5100, 7800, 6400, 11800, 15400, 12600, 17800]
      }
    ]
  }

  var salesGraphChartOptions = {
    maintainAspectRatio: false,
    responsive: true,
    legend: {
      display: false
    },
    scales: {
      xAxes: [{
        ticks: {
          fontColor: '#ffffff',
          fontSize: 11
        },
        gridLines: {
          display: false,
          color: 'rgba(255, 255, 255, 0.2)',
          drawBorder: false
        }
      }],
      yAxes: [{
        ticks: {
          stepSize: 5000,
          fontColor: '#ffffff',
          fontSize: 11
        },
        gridLines: {
          display: true,
          color: 'rgba(255, 255, 255, 0.2)',
          drawBorder: false
        }
      }]
    }
  }

  // This will get the first returned node in the jQuery collection.
  // eslint-disable-next-line no-unused-vars
  var salesGraphChart = new Chart(salesGraphChartCanvas, { // lgtm[js/unused-local-variable]
    type: 'line',
    data: salesGraphChartData,
    options: salesGraphChartOptions
  })
})
