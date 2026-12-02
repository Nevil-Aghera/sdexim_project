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

  // jvectormap data for World Map highlighting India (Rajkot Hub) & Export Regions
  var visitorsData = {
    in: 3450, // India (Rajkot HQ)
    us: 1250,
    ae: 980,
    gb: 720,
    de: 640,
    ca: 580,
    au: 490,
    sg: 410
  }

  // World map by jvectormap
  if ($('#world-map').length > 0) {
    try {
      $('#world-map').vectorMap({
        map: 'world_en',
        backgroundColor: 'transparent',
        regionStyle: {
          initial: {
            fill: 'rgba(255, 255, 255, 0.65)',
            'fill-opacity': 1,
            stroke: 'rgba(0,0,0,.15)',
            'stroke-width': 0.8,
            'stroke-opacity': 1
          },
          hover: {
            fill: '#ffc107',
            'fill-opacity': 0.95
          }
        },
        series: {
          regions: [{
            values: visitorsData,
            scale: ['#ffffff', '#007bff'],
            normalizeFunction: 'polynomial'
          }]
        },
        onRegionLabelShow: function (e, el, code) {
          if (code === 'in') {
            el.html(el.html() + ': ' + (visitorsData[code] || 3450) + ' visitors (Primary Hub: Rajkot, Gujarat)')
          } else if (typeof visitorsData[code] !== 'undefined') {
            el.html(el.html() + ': ' + visitorsData[code] + ' export inquiries')
          }
        }
      })
    } catch (err) {
      console.warn('World map initialization: ', err)
    }
  }

  // Sparkline charts
  if ($('#sparkline-1').length > 0 && typeof Sparkline !== 'undefined') {
    var sparkline1 = new Sparkline($('#sparkline-1')[0], { width: 80, height: 50, lineColor: '#92c1dc', endColor: '#ebf4f9' })
    sparkline1.draw([850, 920, 1050, 1200, 1340, 1480, 1620, 1950, 2400, 3100, 3450])
  }
  if ($('#sparkline-2').length > 0 && typeof Sparkline !== 'undefined') {
    var sparkline2 = new Sparkline($('#sparkline-2')[0], { width: 80, height: 50, lineColor: '#92c1dc', endColor: '#ebf4f9' })
    sparkline2.draw([12, 18, 25, 34, 40, 48, 55, 62, 70, 78, 85])
  }
  if ($('#sparkline-3').length > 0 && typeof Sparkline !== 'undefined') {
    var sparkline3 = new Sparkline($('#sparkline-3')[0], { width: 80, height: 50, lineColor: '#92c1dc', endColor: '#ebf4f9' })
    sparkline3.draw([2, 5, 8, 11, 14, 18, 21, 24, 28, 30, 35])
  }

  // The Calender
  var calendarInitialised = false
  $('#calendar').datetimepicker({
    format: 'L',
    inline: true
  })
  setTimeout(function () {
    calendarInitialised = true
  }, 400)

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
    if (!calendarInitialised) return
    if (e.date) {
      var dateKey = e.date.format('YYYY-MM-DD')
      var displayDate = e.date.format('DD/MM/YYYY')
      showOrdersForDate(dateKey, displayDate)
    }
  })

  // Prevent modal backdrop freeze when closed
  $('#modal-date-orders, #modal-add-event').on('hidden.bs.modal', function () {
    $('.modal-backdrop').remove()
    $('body').removeClass('modal-open').css('padding-right', '')
  })

  function showOrdersForDate(dateKey, displayDate) {
    var ordersMap = window.DB_CALENDAR_ORDERS || {}
    var orders = ordersMap[dateKey] || []

    $('#modal-order-date-display').text(displayDate)
    var html = ''

    if (orders.length > 0) {
      html += '<div class="alert alert-success mb-3"><i class="fas fa-check-circle mr-2"></i><b>' + orders.length + ' Order(s)</b> found for ' + displayDate + ':</div>'
      html += '<div class="table-responsive"><table class="table table-bordered table-striped table-hover mb-0">'
      html += '<thead class="thead-light"><tr><th>Invoice No</th><th>Customer</th><th>Mobile</th><th>City</th><th>Amount</th><th>Date</th><th class="text-center">Action</th></tr></thead><tbody>'
      for (var i = 0; i < orders.length; i++) {
        var ord = orders[i]
        html += '<tr>'
        html += '<td><span class="badge badge-info">' + (ord.invoice_no || 'N/A') + '</span></td>'
        html += '<td><b>' + (ord.customer_name || 'N/A') + '</b></td>'
        html += '<td>' + (ord.mobile || '-') + '</td>'
        html += '<td>' + (ord.city || '-') + '</td>'
        html += '<td><span class="badge badge-success font-weight-bold">₹' + (ord.total_amount ? Number(ord.total_amount).toLocaleString('en-IN') : '0') + '</span></td>'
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
      html += '<div class="mt-3">'
      html += '<a href="add_order.php" class="btn btn-sm btn-success mr-2"><i class="fas fa-plus mr-1"></i>Create Order for this Date</a>'
      html += '<button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>'
      html += '</div>'
      html += '</div>'
    }

    $('#modal-date-orders-body').html(html)
    $('#modal-date-orders').modal('show')
  }

  // SLIMSCROLL FOR CHAT WIDGET
  if ($('#chat-box').length > 0) {
    $('#chat-box').overlayScrollbars({
      height: '250px'
    })
  }

  /* Real-Time Database Sales & Orders Data */
  var salesDb = window.DB_SALES_DATA || {
    monthlySales: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
    monthlyOrders: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
    totalRevenue: 0,
    totalOrders: 0,
    rajkotCustomers: 0,
    rajkotOrders: 0
  }

  /* Chart.js Charts */
  // Sales Chart with Dual Y-Axes matching Photo 1:
  // - Left Y-Axis (id: y): Order Revenue (Rs) as Line / Area
  // - Right Y-Axis (id: y1): Orders Count as Bar (beginAtZero, stepSize 1, drawOnChartArea false)
  var salesChartCanvasEl = document.getElementById('revenue-chart-canvas')
  if (salesChartCanvasEl) {
    var monthNames = {
      Jan: 'January', Feb: 'February', Mar: 'March', Apr: 'April',
      May: 'May', Jun: 'June', Jul: 'July', Aug: 'August',
      Sep: 'September', Oct: 'October', Nov: 'November', Dec: 'December'
    }

    function initSalesChart(labels, revenue, orders) {
      var salesChartCanvas = salesChartCanvasEl.getContext('2d')

      // Left axis max: highest revenue + 15% (rounded up to the next 1,000)
      var maxRevenue = revenue.length ? Math.max.apply(null, revenue) : 0
      var revMax = 1000
      if (maxRevenue > 0) {
        revMax = Math.ceil((maxRevenue * 1.15) / 1000) * 1000
      }

      // Right axis max: highest order count + 1
      var maxOrders = orders.length ? Math.max.apply(null, orders) : 0
      var ordMax = (maxOrders > 0 ? maxOrders : 0) + 1
      if (ordMax < 2) ordMax = 2

      var isDark = $('body').hasClass('dark-mode')
      var textColor = isDark ? '#8b95a5' : '#666666'
      var gridColor = isDark ? 'rgba(255, 255, 255, 0.08)' : 'rgba(0, 0, 0, 0.06)'

      var salesChartData = {
        labels: labels,
        datasets: [
          {
            type: 'bar',
            label: 'Orders Count',
            yAxisID: 'y1',
            backgroundColor: 'rgba(54, 162, 235, 0.7)',
            borderColor: '#3a8fc7',
            borderWidth: 2,
            barPercentage: 0.7,
            order: 2,
            data: orders
          },
          {
            type: 'line',
            label: 'Order Revenue (Rs)',
            yAxisID: 'y',
            borderColor: '#28a745',
            borderWidth: 3,
            lineTension: 0.4,
            tension: 0.4,
            fill: true,
            backgroundColor: 'rgba(40, 167, 69, 0.35)',
            pointRadius: 5,
            pointBackgroundColor: '#28a745',
            pointBorderColor: '#28a745',
            pointHoverRadius: 7,
            pointHoverBackgroundColor: '#ffffff',
            pointHoverBorderColor: '#28a745',
            order: 1, // Line drawn above bars
            data: revenue
          }
        ]
      }

      var salesChartOptions = {
        maintainAspectRatio: false,
        responsive: true,
        legend: {
          display: false // Disabled in favor of custom legend above
        },
        tooltips: {
          mode: 'index',
          intersect: false,
          callbacks: {
            title: function (tooltipItems, chartConfig) {
              if (!tooltipItems.length) return ''
              var rawLabel = chartConfig.labels[tooltipItems[0].index] || ''
              var parts = rawLabel.split(' ') // e.g. ["Jan", "2027"]
              var fullMonth = monthNames[parts[0]] || parts[0]
              return parts[1] ? fullMonth + ' ' + parts[1] : fullMonth // e.g. "January 2027"
            },
            label: function (tooltipItem, chartConfig) {
              var ds = chartConfig.datasets[tooltipItem.datasetIndex]
              var val = tooltipItem.yLabel !== undefined ? tooltipItem.yLabel : tooltipItem.value
              if (ds.yAxisID === 'y' || ds.label.indexOf('Revenue') !== -1) {
                return 'Revenue: Rs ' + Number(val).toLocaleString('en-IN')
              } else {
                return 'Orders: ' + val
              }
            }
          }
        },
        scales: {
          xAxes: [{
            gridLines: {
              display: false
            },
            ticks: {
              autoSkip: false, // All 12 labels visible
              minRotation: 30,
              maxRotation: 30,
              fontColor: textColor
            }
          }],
          yAxes: [
            {
              id: 'y',
              type: 'linear',
              position: 'left',
              scaleLabel: {
                display: true,
                labelString: 'Order Revenue (Rs)',
                fontStyle: 'bold',
                fontColor: textColor
              },
              gridLines: {
                display: true,
                color: gridColor,
                zeroLineColor: gridColor
              },
              ticks: {
                beginAtZero: true,
                min: 0,
                max: revMax,
                fontColor: textColor,
                callback: function (value) {
                  return 'Rs ' + Number(value).toLocaleString('en-IN')
                }
              }
            },
            {
              id: 'y1',
              type: 'linear',
              position: 'right',
              scaleLabel: {
                display: true,
                labelString: 'Orders Count',
                fontStyle: 'bold',
                fontColor: textColor
              },
              gridLines: {
                display: false,
                drawBorder: false,
                drawOnChartArea: false
              },
              ticks: {
                beginAtZero: true,
                min: 0,
                max: ordMax,
                stepSize: 1,
                precision: 0,
                fontColor: textColor,
                callback: function (value) {
                  if (Math.floor(value) === value) {
                    return value
                  }
                }
              }
            }
          ]
        }
      }

      if (window.salesChartInstance && typeof window.salesChartInstance.destroy === 'function') {
        window.salesChartInstance.destroy()
      }
      window.salesChartInstance = new Chart(salesChartCanvas, {
        type: 'bar',
        data: salesChartData,
        options: salesChartOptions
      })
    }

    // Load from backend endpoint get_sales_chart.php
    $.ajax({
      url: 'get_sales_chart.php',
      type: 'GET',
      dataType: 'json'
    }).done(function (res) {
      if (res && res.labels && res.labels.length === 12) {
        initSalesChart(res.labels, res.revenue, res.orders)
      } else {
        fallbackChart()
      }
    }).fail(function () {
      fallbackChart()
    })

    function fallbackChart() {
      // Default rolling window ending Jan 2027
      var fallbackLabels = ['Feb 2026', 'Mar 2026', 'Apr 2026', 'May 2026', 'Jun 2026', 'Jul 2026', 'Aug 2026', 'Sep 2026', 'Oct 2026', 'Nov 2026', 'Dec 2026', 'Jan 2027']
      var fallbackRev = [0, 0, 0, 0, 0, 0, 0, 0, 6720, 0, 0, 2700]
      var fallbackOrders = [0, 0, 0, 0, 0, 0, 0, 0, 4, 0, 0, 1]
      initSalesChart(fallbackLabels, fallbackRev, fallbackOrders)
    }
  }

  // Real-Time Invoices by Area Donut Chart (#line-chart)
  var salesGraphCanvas = document.getElementById('line-chart')
  if (salesGraphCanvas) {
    if (window.salesDonutChart && typeof window.salesDonutChart.destroy === 'function') {
      window.salesDonutChart.destroy()
    } else if (salesGraphCanvas._chart && typeof salesGraphCanvas._chart.destroy === 'function') {
      salesGraphCanvas._chart.destroy()
    }

    var salesGraphChartCanvas = salesGraphCanvas.getContext('2d')
    var isDark = $('body').hasClass('dark-mode')
    var cardBgColor = isDark ? '#343a40' : '#ffffff'

    // Initial default data: Rajkot 1, Other India 3, Export 0, total 4
    var initialAreaLabels = ['Rajkot', 'Other India', 'Export']
    var initialAreaData = [1, 3, 0]

    var salesDonutData = {
      labels: initialAreaLabels,
      datasets: [
        {
          data: initialAreaData,
          backgroundColor: ['#007bff', '#28a745', '#ffc107'],
          hoverBackgroundColor: ['#0069d9', '#218838', '#e0a800'],
          borderWidth: 3,
          borderColor: cardBgColor
        }
      ]
    }

    var salesDonutOptions = {
      responsive: true,
      maintainAspectRatio: false,
      cutoutPercentage: 62,
      legend: {
        display: false // Custom HTML legend below the chart
      },
      tooltips: {
        callbacks: {
          label: function (tooltipItem, data) {
            var label = data.labels[tooltipItem.index] || ''
            var val = data.datasets[0].data[tooltipItem.index] || 0
            return label + ' invoices: ' + val
          }
        }
      }
    }

    window.salesDonutChart = new Chart(salesGraphChartCanvas, {
      type: 'doughnut',
      data: salesDonutData,
      options: salesDonutOptions
    })
    salesGraphCanvas._chart = window.salesDonutChart

    // Function to update existing chart without recreating it
    function updateInvoiceAreaDonut(dataArr, totalCount) {
      if (window.salesDonutChart && window.salesDonutChart.data && window.salesDonutChart.data.datasets.length > 0) {
        window.salesDonutChart.data.datasets[0].data = dataArr
        window.salesDonutChart.update()
      }

      var computedTotal = (totalCount !== undefined) ? totalCount : ((dataArr[0] || 0) + (dataArr[1] || 0) + (dataArr[2] || 0))
      $('#invoice-donut-total').text(computedTotal)
      $('#legend-label-rajkot').text('Rajkot (' + (dataArr[0] || 0) + ')')
      $('#legend-label-other').text('Other India (' + (dataArr[1] || 0) + ')')
      $('#legend-label-export').text('Export (' + (dataArr[2] || 0) + ')')
    }
    window.updateInvoiceAreaDonut = updateInvoiceAreaDonut

    // Fetch from backend endpoint on page load and every 30 seconds
    function fetchInvoiceAreaData() {
      $.ajax({
        url: 'get_invoice_area_chart.php',
        type: 'GET',
        dataType: 'json'
      }).done(function (res) {
        if (res && res.data && res.data.length === 3) {
          updateInvoiceAreaDonut(res.data, res.total)
        }
      }).fail(function (xhr, status, error) {
        console.warn('Failed to load invoice area chart data:', error)
      })
    }

    // Initial fetch on page load
    fetchInvoiceAreaData()

    // Real-time polling: Every 30 seconds
    setInterval(fetchInvoiceAreaData, 30000)
  }
})
