@extends('layouts.app')

@section('title','Health Progress')

@section('content')
<div class="container my-3">
    <h1 class="mb-4 text-center">Your Health Progress</h1>

    <div class="row">

        <!-- Bar Chart -->
        <div class="col-md-12 mb-5">
            <div class="card p-3" 
                 style="background-color: rgba(255, 255, 255, 0.1); 
                        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); 
                        border: none; 
                        border-radius: 0.5rem;">
                <canvas id="barChart" height="600"></canvas>
            </div>
        </div>

        <!-- Pie Chart -->
        <div class="col-md-12 mb-4">
            <div class="card p-3" 
                 style="background-color: rgba(255, 255, 255, 0.1); 
                        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); 
                        border: none; 
                        border-radius: 0.5rem;">
                <canvas id="pieChart" height="400"></canvas>
            </div>
        </div>

        <!-- Pie Chart Table -->
        <div class="col-md-12 mb-4">
            <div class="card p-3" 
                 style="background-color: rgba(255, 255, 255, 0.1); 
                        box-shadow: 0 4px 10px rgba(152, 151, 151, 0.1); 
                        border: none; 
                        border-radius: 0.5rem;">
                <h5 class="mb-3 text-center">Daily Health & Pain Summary</h5>
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0" id="healthTable">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Pain Level</th>
                                <th>Health Score</th>
                                <th>Guidance / Action</th>
                                <th>Status / Summary</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- JS will populate -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
let barCtx = document.getElementById('barChart').getContext('2d');
let pieCtx = document.getElementById('pieChart').getContext('2d');

// Initialize Bar Chart
let barChart = new Chart(barCtx, {
    type: 'bar',
    data: {
        labels: [],
        datasets: [
            {
                label: 'Pain Level',
                data: [],
                backgroundColor: 'rgba(255, 99, 132, 0.7)'
            },
            {
                label: 'Health Score',
                data: [],
                backgroundColor: 'rgba(54, 162, 235, 0.7)'
            }
        ]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                min: 0,
                max: 100,
                beginAtZero: true
            }
        }
    }
});

// Initialize Pie Chart
let pieChart = new Chart(pieCtx, {
    type: 'pie',
    data: {
        labels: [
            '0 No Pain','1','2','3','4',
            '5 Medium','6','7','8','9',
            '10 Severe'
        ],
        datasets: [{
            label: 'Pain Level Distribution',
            data: [],
            backgroundColor: [
                '#00C853','#64DD17','#AEEA00','#FFD600','#FFAB00',
                '#FF9100','#FF6D00','#FF3D00','#DD2C00','#C62828','#B71C1C'
            ],
            borderColor: '#ffffff',
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        radius: '80%',
        plugins: {
            legend: {
                position: 'right',
                labels: {
                    boxWidth: 20,
                    padding: 10
                }
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return "No Of Days: " + context.raw;
                    }
                }
            }
        }
    }
});

// Fetch & Update Data
function fetchProgressData() {
    $.ajax({
        url:"{{ route('healths.data') }}",
        method:"GET",
        success:function(res){

            // Update Bar Chart
            barChart.data.labels = res.labels;
            barChart.data.datasets[0].data = res.painData;
            barChart.data.datasets[1].data = res.healthScore;
            barChart.update();

            // Update Pie Chart
            let levels = Array.from({length:11}, (_,i)=> i);
            let pieData = levels.map(level =>
                res.painData.filter(x => x == level).length
            );
            pieChart.data.datasets[0].data = pieData;
            pieChart.update();

            // Update Table
            let tableBody = '';
            for(let i=0;i<res.labels.length;i++){
                let guidance = '';
                let status = '';

                // Guidance / Action
                if(res.healthScore[i] < 50){
                    guidance += 'Drink more water, exercise, sleep well.';
                    status += 'Health low';
                } else {
                    status += 'Good! Keep it up.';
                }

                if(res.painData[i] > 7){
                    guidance += (guidance ? ' / ' : '') + 'Rest, take medicine if prescribed.';
                    status += (status ? ' / ' : '') + 'Pain high';
                }

                tableBody += `<tr>
                    <td>${res.labels[i]}</td>
                    <td>${res.painData[i]}</td>
                    <td>${res.healthScore[i]}%</td>
                    <td>${guidance}</td>
                    <td>${status}</td>
                </tr>`;
            }

            $('#healthTable tbody').html(tableBody);
        }
    });
}

// Initial Load + Auto Refresh every 5 sec
fetchProgressData();
setInterval(fetchProgressData,5000);
</script>
@endsection
