@props(['userData','data'])


<script src="{{asset('admin-assets/js/plugins/chartjs.min.js')}}"></script>
<script>
    var ctx1 = document.getElementById("chart-line").getContext("2d");

    // Gradient for bars
    var gradientStroke1 = ctx1.createLinearGradient(0, 230, 0, 50);
    gradientStroke1.addColorStop(0, 'rgba(66, 134, 121, 0.8)');  // Darker color at the bottom
    gradientStroke1.addColorStop(0.4, 'rgba(46, 194, 169, 0.6)');  // Lighter color in the middle
    gradientStroke1.addColorStop(1, 'rgba(94, 228, 212, 0.2)');    // Lightest color at the top

    var months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
    // var data = [0,0,0,0,0,0,0,0,0,0,0,0];

    // @foreach($userData as $user)
    //     data[{{$user->month}}-1] = {{$user->count}};
    // @endforeach
    // Mock data for testing starts here (Replace with actual data from above)
    var userData = [
        { month: 1, count: 30 },
        { month: 2, count: 25 },
        { month: 3, count: 40 },
        { month: 4, count: 15 },
        { month: 5, count: 50 },
        { month: 6, count: 60 },
        { month: 7, count: 30 },
        { month: 8, count: 20 },
        { month: 9, count: 10 },
        { month: 10, count: 35 },
        { month: 11, count: 45 },
        { month: 12, count: 50 }
    ];

    var data = Array(12).fill(0);
    userData.forEach(function(user) {
        data[user.month - 1] = user.count;
    });
    //mock Data ends here


    var currentMonth = (new Date()).getMonth();
    var slicedLabel;
    var slicedData;

    if(currentMonth - 5 < 0) {
        var secondHalfData = data.slice(0, currentMonth + 1);
        var firstHalfData = data.slice(currentMonth - 5);

        var secondHalfLabel = months.slice(0, currentMonth + 1);
        var firstHalfLabel = months.slice(currentMonth - 5);
        slicedLabel = firstHalfLabel.concat(secondHalfLabel);
        slicedData = firstHalfData.concat(secondHalfData);
    } else {
        slicedLabel = months.slice(currentMonth - 5, currentMonth + 1);
        slicedData = data.slice(currentMonth - 5, currentMonth + 1);
    }

    if(slicedData.every(d => d === 0)) {
    slicedData = [0]; // For fallback rendering
    slicedLabel = ["No Data Available"]; // Custom message
    }

    new Chart(ctx1, {
        type: "bar",  // Bar chart type
        data: {
            labels: slicedLabel,
            datasets: [{
                label: "Joined Users",
               backgroundColor: (slicedData.every(d => d === 0)) ? 'rgba(211, 211, 211, 0.5)' : gradientStroke1,  // Gradient background color
                borderColor: "#2EC2A9",           // Soft border color
                borderWidth: 2,                   // Subtle border width for each bar
                data: slicedData,
                maxBarThickness: 24,                // Maximum bar thickness for consistency
                borderRadius: 12,                 // Rounded corners for bars
                hoverBackgroundColor: '#2EC2A9',  // Color when hovering over the bars
                hoverBorderColor: '#2EC2A9',      // Hover border color
                hoverBorderWidth: 3,              // Border width on hover
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,             // Display the legend
                    position: 'top',           // Position the legend at the top
                    labels: {
                        font: {
                            size: 14,            // Bigger font size for clarity
                            family: "Arial, sans-serif",
                            weight: 'bold',
                        },
                        color: "#333",         // Darker color for better contrast
                    }
                },
                tooltip: {
                    enabled: true,              // Enable tooltips
                    backgroundColor: 'rgba(0, 0, 0, 0.7)', // Dark background for tooltips
                    titleColor: '#fff',         // White title for the tooltip
                    bodyColor: '#fff',          // White body text for the tooltip
                    borderColor: '#2EC2A9',     // Border color for tooltip
                    borderWidth: 1,             // Border width of the tooltip
                    padding: 10,                // Padding around the tooltip content
                },
            },
            interaction: {
                intersect: false,
                mode: 'index',                  // Tooltip interaction mode
            },
            scales: {
                y: {
                    grid: {
                        drawBorder: false,
                        display: true,
                        drawOnChartArea: true,
                        drawTicks: false,
                        borderDash: [5, 5]
                    },
                    ticks: {
                        display: true,
                        padding: 10,
                        color: '#fbfbfb',
                        font: {
                            size: 11,
                            family: "Open Sans",
                            style: 'normal',
                            lineHeight: 2
                        },
                        beginAtZero: true,
                    }
                },
                x: {
                    grid: {
                        drawBorder: false,
                        display: false,
                        drawOnChartArea: false,
                        drawTicks: false,
                        borderDash: [5, 5]
                    },
                    ticks: {
                        display: true,
                        color: '#808080',
                        padding: 20,
                        font: {
                            size: 11,
                            family: "Open Sans",
                            style: 'normal',
                            lineHeight: 2
                        },
                    }
                },
            },
            animation: {
                duration: 1000,         // Smooth animation
                easing: 'easeOutBounce', // Easing function for smoothness
            },
        },
    });
</script>
 {{-- <script>
    var ctx1 = document.getElementById("chart-line").getContext("2d");

    var gradientStroke1 = ctx1.createLinearGradient(0, 230, 0, 50);

    gradientStroke1.addColorStop(1, 'rgba(94, 114, 228, 0.2)');
    gradientStroke1.addColorStop(0.2, 'rgba(94, 114, 228, 0.0)');
    gradientStroke1.addColorStop(0, 'rgba(94, 114, 228, 0)');
    var months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
    var data = [0,0,0,0,0,0,0,0,0,0,0,0];

    @foreach($userData as $user)
        data[{{$user->month}}-1] = {{$user->count}};
    @endforeach
    var currentMonth = (new Date()).getMonth();
    var slicedLabel;
    var slicedData;
    if(currentMonth - 5 < 0) {
        var secondHalfData = data.slice(0, currentMonth + 1);
        var firstHalfData = data.slice(currentMonth - 5);

        var secondHalfLabel = months.slice(0, currentMonth + 1);
        var firstHalfLabel = months.slice(currentMonth - 5);
        slicedLabel = firstHalfLabel.concat(secondHalfLabel);
        slicedData = firstHalfData.concat(secondHalfData);
    } else {
        slicedLabel = months.slice(currentMonth - 5, currentMonth + 1);
        slicedData = data.slice(currentMonth - 5, currentMonth + 1);
    }

    new Chart(ctx1, {
      type: "line",
      data: {
        labels: slicedLabel,
        datasets: [{
          label: "Joined Users",
          tension: 0.4,
          borderWidth: 0,
          pointRadius: 0,
          borderColor: "#5e72e4",
          backgroundColor: gradientStroke1,
          borderWidth: 3,
          fill: true,
          data: slicedData,
          maxBarThickness: 6

        }],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            display: false,
          }
        },
        interaction: {
          intersect: false,
          mode: 'index',
        },
        scales: {
          y: {
            grid: {
              drawBorder: false,
              display: true,
              drawOnChartArea: true,
              drawTicks: false,
              borderDash: [5, 5]
            },
            ticks: {
              display: true,
              padding: 10,
              color: '#fbfbfb',
              font: {
                size: 11,
                family: "Open Sans",
                style: 'normal',
                lineHeight: 2
              },
            }
          },
          x: {
            grid: {
              drawBorder: false,
              display: false,
              drawOnChartArea: false,
              drawTicks: false,
              borderDash: [5, 5]
            },
            ticks: {
              display: true,
              color: '#808080',
              padding: 20,
              font: {
                size: 11,
                family: "Open Sans",
                style: 'normal',
                lineHeight: 2
              },
            }
          },
        },
      },
    });
  </script> --}}
  <script>
var doughnutLabels = ['House', 'Land', 'Apartment', 'Building', 'Shop','Warehouse/Factory','Hotel/resort'];
var salesData=[];
var stockData=[];

@foreach ($data as $item )
    salesData.push({{$item->sale_count}});
    stockData.push({{$item->stock_count}});
@endforeach

doughnutChartMaker( salesData,doughnutLabels,'doughnut-chart1')
doughnutChartMaker( stockData,doughnutLabels,'doughnut-chart2')
// doughnutChartMaker()
function doughnutChartMaker( data, labels,element) {
    const ctx = document.getElementById(element).getContext('2d');
    const chart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    label: '# of Votes',
                    data: data,
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.2)',
                        'rgba(54, 162, 235, 0.2)',
                        'rgba(255, 206, 86, 0.2)',
                        'rgba(75, 192, 192, 0.2)',
                        'rgba(153, 102, 255, 0.2)',
                        'rgba(255, 159, 64, 0.2)'
                    ],
                    borderColor: [
                        'rgba(255, 99, 132, 1)',
                        'rgba(54, 162, 235, 1)',
                        'rgba(255, 206, 86, 1)',
                        'rgba(75, 192, 192, 1)',
                        'rgba(153, 102, 255, 1)',
                        'rgba(255, 159, 64, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                            intersect: false,
                            mode: 'index',
                            },
                }
            });
return chart;
}
  </script>
