<?php
require_once('phpexecution/uniretrieve.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="server-css/server-report.css" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="icon" type="image/x-icon" href="server-css/pictures/Logo/brgylogo.svg" />
    <title>Server-Report</title>
    <style>
        #chartContainer {
            width: 100%;
            height: 390px;
            max-height: 390px;
            margin: 0;
            border: 2.5px solid black;
            border-radius: 5px;
        }

#pieChartWrapper {
    display: flex;
    flex-direction: row;
    align-items: center;
    max-width: 450px;
    border: 2.5px solid black;
    border-radius: 5px;
    padding: 10px 10px;
    margin: 2px 15px;
    box-sizing: border-box; /* Include padding and border in width */
    flex-wrap: wrap; /* Allow children to wrap on small screens */
    width: 100%;
    height: 390px;
}

#pieChartContainer {
    flex: 1 1 70%;
    padding-right: 10px; /* reduce padding */
    box-sizing: border-box;
    max-width: 60%; /* ensure max width */
    min-width: 200px; /* optional, to avoid too small */
}

#sexTotalLabel {
    flex: 1 1 30%;
    font-size: 1.1em;
    padding: 0;
    border-left: 2px;
    color: #333;
    box-sizing: border-box;
    max-width: 40%;
    min-width: 100px; /* optional, to keep it readable */
    text-align: left; /* center the total */
    white-space: pre-line;
}
#ageHistogramWrapper {
    display: flex;
    flex-direction: row;
    align-items: center;
    max-width: 450px;
    border: 2.5px solid black;
    border-radius: 5px;
    padding: 10px 10px;
    margin: 2px 15px;
    box-sizing: border-box; /* Include padding and border in width */
    flex-wrap: wrap; /* Allow children to wrap on small screens */
    width: 100%;
    height: 390px;
}

        .h1button {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        .h1button h1 {
            margin: 0;
        }
        .h1button img {
            max-height: 14px;
            max-width: 14px;
            margin-right: 8px;
        }
        .h1button button {
            font-size: 15px;
            font-weight: bold;
            color: white;
            border-radius: 8px;
            background-color: #088e71;
            padding: 8px 16px;
            border: none;
            align-self: center; /* Align button vertically */
        }
        #totalsContainer {
            text-align: center;
            margin-top: 5px;
        }
        #totalsContainer div {
            display: inline-flex;
            align-items: center;
            margin: 0 10px;
        }
        #totalsContainer div div {
            width: 20px;
            height: 20px;
            margin-right: 5px;
        }
    </style>
</head>
<body>
<div class="sidebar">
        <div id="sidebartopa">
            <a href="mainadmin-dashboard.php">
                <div id="sidebartopwimg" class="sidebartopwimg">
                    <img src="server-css/pictures/sidebar/homeactive.svg" alt="home">
                    <span>Home</span>    
                </div>
            </a>
            
            <a href="main-resident-data.php">
                <div id="sidebartopwimg" class="sidebartopwimg">
                    <img src="server-css/pictures/sidebar/folder.svg" alt="Profile" />
                    <span>Resident Information</span>
                </div>
            </a>
            
            <a href="main-report.php">
                <div id="sidebartopwimg" class="sidebartopwimg active" onclick="toggleActive('sidebartopwimg1')">
                    <img src="server-css/pictures/sidebar/bar_chart.svg" alt="home">
                    <span>Report</span>    
                </div>
            </a>

            <a href="main-server-profile.php">
                <div id="sidebartopwimg" class="sidebartopwimg">
                    <img src="server-css/pictures/sidebar/profile.svg" alt="Profile">
                    <span>Profile</span>   
                </div>
            </a>
            <a href="main-add-admin.php">
                <div id="sidebartopwimg" class="sidebartopwimg">
                    <img src="server-css/pictures/sidebar/addmin.svg" alt="Profile">
                    <span>New Admin</span>   
                </div>
            </a>

            <a href="main-edit_barangay_officials.php">
                <div id="sidebartopwimg" class="sidebartopwimg">
                    <img src="server-css/pictures/sidebar/teamwork.svg" alt="">
                    <span>Barangay Officials</span>   
                </div>
            </a>

            <a href="main-audit_trail.php">
                <div id="sidebartopwimg" class="sidebartopwimg">
                    <img src="server-css/pictures/sidebar/audit.svg" alt="Audit Trail">
                    <span>Audit Trail</span>   
                </div>
            </a> 
        </div>

        <div id="sidebarbottoma">
            <a href="phpexecution/endsession.php">
                <div id="sidebartopwimg" class="sidebartopwimg">
                    <img src="server-css/pictures/sidebar/logout.svg" alt="Logout" />
                    <span>Logout</span>
                </div>
            </a>
        </div>

        <hr/>

        <div id="profilebox">
            <div id="profileimage"></div>

            <div id="namebox">
                <h5 id="firstname"><?php echo ucfirst($_SESSION['server']['username']); ?></h5>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function () {
            var firstname = $("#firstname").text();
            var intials = firstname.charAt(0).toUpperCase();
            $("#profileimage").text(intials);
        });
    </script>

    <section id="for100vh chartSection">
        <div id="aboutsection">
            
            <div class="h1button">
                <h1 class="dashboard-title">REPORT</h1>
                
                <button id="printChartButton">
                    <img src="server-css/pictures/sidebar/report_save.svg" alt="save.svg" />
                    SAVE
                </button>
            </div>


                <div id="chartContainer">
                    <canvas id="fileRequestChart"></canvas>
                </div>
                

<!-- Container wrapping pie chart and age histogram side-by-side -->
<div style="display: flex; flex-direction: row; flex-wrap: wrap; justify-content: center;">

<div id="pieChartWrapper">
      <div id="pieChartContainer">
          <h3 style="text-align:center;">Gender Distribution</h3>
          <canvas id="sexDistributionChart"></canvas>
      </div>
      <div id="sexTotalLabel">Total: 0</div>
  </div>

  <div id="ageHistogramWrapper">
      <canvas id="ageDistributionHistogram"></canvas>
  </div>
    </div>
</div>

    </section>

<script> 
$(document).ready(function () {
    function fetchData() {
        $.ajax({
            url: "phpexecution/report-fetch-data.php",
            method: "GET",
            dataType: "json",
            success: function (response) {
                const data = response.data;
                const fileCodeTotals = response.totals;
                const sexData = response.sex;
                const ageGroupsData = response.ageGroups || [];

                const months = [
                    "January", "February", "March", "April", "May", "June",
                    "July", "August", "September", "October", "November", "December"
                ];

                const fileCodes = [...new Set(data.map(item => item.file_code))];
                const monthlyData = {};

                // Initialize monthly data
                months.forEach(month => {
                    monthlyData[month] = {
                        total: 0,
                        fileCounts: {}
                    };
                    fileCodes.forEach(fileCode => {
                        monthlyData[month].fileCounts[fileCode] = 0;
                    });
                });

                // Populate monthly data
                data.forEach(item => {
                    const month = months[item.month - 1];
                    monthlyData[month].fileCounts[item.file_code] = item.count;
                    monthlyData[month].total += item.count;
                });

                // Fixed professional color palette
                const fixedColors = [
                    '#1f77b4', '#ff7f0e', '#2ca02c', '#d62728', '#9467bd',
                    '#8c564b', '#e377c2', '#7f7f7f', '#bcbd22', '#17becf'
                ];

                // Prepare data for bar chart
                const labels = months;
                const datasets = fileCodes.map((fileCode, index) => ({
                    label: fileCode,
                    data: months.map(month => monthlyData[month].fileCounts[fileCode]),
                    borderColor: fixedColors[index % fixedColors.length],
                    backgroundColor: fixedColors[index % fixedColors.length],
                    fill: false
                }));

                renderBarChart(labels, datasets, months.map(month => monthlyData[month].total));
                displayTotals(fileCodeTotals, datasets);

                // Prepare data for pie chart (sex distribution)
                const sexLabels = sexData.map(item =>
                    item.sex.charAt(0).toUpperCase() + item.sex.slice(1).toLowerCase()
                );
                const sexCounts = sexData.map(item => parseInt(item.count));

                renderPieChart(sexLabels, sexCounts);

                // Prepare data for age histogram
// Use only the exact groups you have from PHP starting from 18-21
const predefinedAgeGroups = [
    "18-21", "22-25", "26-30", "31-35", "36-40", 
    "41-45", "46-55", "56-70"
];

// Initialize counts to zero for these groups
const ageGroupMap = {};
predefinedAgeGroups.forEach(group => {
    ageGroupMap[group] = 0;
});

// Populate the counts from the response
ageGroupsData.forEach(item => {
    if (ageGroupMap.hasOwnProperty(item.age_group)) {
        ageGroupMap[item.age_group] = parseInt(item.count);
    }
});

const ageLabels = Object.keys(ageGroupMap);
const ageCounts = Object.values(ageGroupMap);

renderAgeHistogram(ageLabels, ageCounts);

                renderAgeHistogram(ageLabels, ageCounts);
            },
            error: function (xhr, status, error) {
                console.error(xhr.responseText);
            },
        });
    }

    let barChartInstance = null;
    let pieChartInstance = null;
    let ageHistogramInstance = null;

    function renderBarChart(labels, datasets, totals) {
        const ctx = document.getElementById("fileRequestChart").getContext("2d");
        if (barChartInstance) {
            barChartInstance.destroy();
        }
        barChartInstance = new Chart(ctx, {
            type: "bar",
            data: { labels, datasets },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    title: {
                        display: true,
                        text: "File Requests Statistics for the Year",
                        font: { size: 20 }
                    },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                let label = context.dataset.label || "";
                                if (label) label += ": ";
                                if (context.parsed.y !== null) label += context.parsed.y;
                                return label;
                            },
                            title: function (tooltipItems, data) {
                                return data.labels[tooltipItems[0].dataIndex];
                            }
                        }
                    },
                    datalabels: {
                        display: true,
                        align: "end",
                        anchor: "end",
                        formatter: (value, context) => {
                            const index = context.dataIndex;
                            const total = totals[index];
                            return total ? `${total} total` : "";
                        },
                        font: { size: 10 }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: { display: true, text: "Number of Requests" },
                        ticks: {
                            stepSize: 1,
                            maxTicksLimit: 10,
                            callback: function(value) {
                                return Number.isInteger(value) ? value : null;
                            }
                        }
                    },
                    x: {
                        title: { display: true, text: "Months" },
                        ticks: {
                            font: { weight: "bold", color: "black" }
                        }
                    }
                }
            }
        });
    }

    function renderPieChart(labels, data) {
        const ctx = document.getElementById("sexDistributionChart").getContext("2d");
        if (pieChartInstance) {
            pieChartInstance.destroy();
        }

        const fixedPieColors = ['#4CAF50', '#2196F3', '#FFC107', '#F44336', '#9C27B0'];

        pieChartInstance = new Chart(ctx, {
            type: "pie",
            data: {
                labels: labels,
                datasets: [{
                    label: "Sex Distribution",
                    data: data,
                    backgroundColor: fixedPieColors.slice(0, labels.length),
                    borderColor: "#fff",
                    borderWidth: 1,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: "bottom", labels: { font: { size: 14 } } },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                const label = context.label || "";
                                const value = context.parsed || 0;
                                const dataset = context.dataset;
                                const total = dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = total ? ((value / total) * 100).toFixed(2) : 0;
                                return `${label}: ${value} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });

        const totalCount = data.reduce((acc, val) => acc + val, 0);
        let sexCountsText = labels.map((label, i) => `${label}: ${data[i]}`).join('\n');
        document.getElementById("sexTotalLabel").innerText = `${sexCountsText}\nTotal: ${totalCount}`;
    }

    function renderAgeHistogram(labels, data) {
        const ctx = document.getElementById("ageDistributionHistogram").getContext("2d");
        if (ageHistogramInstance) {
            ageHistogramInstance.destroy();
        }
        ageHistogramInstance = new Chart(ctx, {
            type: "bar",
            data: {
                labels: labels,
                datasets: [{
                    label: "Age Distribution",
                    data: data,
                    backgroundColor: "rgba(75, 192, 192, 0.6)",
                    borderColor: "rgba(75, 192, 192, 1)",
                    borderWidth: 1,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    title: {
                        display: true,
                        text: "Age Distribution Histogram",
                        font: { size: 18 }
                    },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                return `Count: ${context.parsed.y}`;
                            }
                        }
                    },
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: { display: true, text: "Number of Requests" },
                        ticks: {
                            stepSize: 1,
                            maxTicksLimit: 10,
                            callback: function(value) {
                                return Number.isInteger(value) ? value : null;
                            }
                        }
                    },
                    x: {
                        title: { display: true, text: "Age Group" },
                        ticks: {
                            font: { weight: "bold", color: "black" }
                        }
                    }
                }
            }
        });
    }

            function displayTotals(fileCodeTotals, datasets) {
                let totalsContainer = $('<div id="totalsContainer" style="text-align: center;"></div>');
                
                for (const [index, dataset] of datasets.entries()) {
                    let fileCode = dataset.label;
                    let total = fileCodeTotals[fileCode];
                    let color = dataset.backgroundColor;

                    let totalItem = $(
                        `<div style="display: inline-flex; align-items: center; margin: 0 10px;">
                            <div style="width: 20px; height: 20px; background-color: ${color}; margin-right: 5px;"></div>
                            <span>${fileCode}: ${total}</span>
                        </div>`
                    );
                    totalsContainer.append(totalItem);
                }

                $('#chartContainer').after(totalsContainer);
            }

    fetchData();

    $('#printChartButton').on('click', function() {
        var canvas = document.getElementById('fileRequestChart');
        var imgData = canvas.toDataURL('image/png');

        var link = document.createElement('a');
        link.download = 'chart.png';
        link.href = imgData;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    });
});
</script>

</body>
</html>
