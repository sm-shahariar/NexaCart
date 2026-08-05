const xValue = [
    "January",
    "February",
    "March",
    "April",
    "May",
    "June",
    "July",
    "August",
    "September",
    "October",
    "November",
    "December",
];

new Chart('myChart', {
    type: 'line',
    data: {
        labels: xValue,
        datasets: [{
            label: 'Sales',
            data: [10, 20, 30, 40, 50, 60, 70, 80, 90, 100, 110, 120],
            borderColor: 'rgb(255, 99, 132)',
            backgroundColor: 'rgba(255, 99, 132, 0.5)',
            fill: false
        },{
            label: 'Expenses',
            data: [100, 203, 330, 410, 150, 602, 170, 80, 890, 2100, 110, 1320],
            borderColor: 'rgb(54, 162, 235)',
            backgroundColor: 'rgba(54, 162, 235, 0.5)',
            fill: false
        }, {
            label: 'Profit',
            data: [150, 220, 330, 240, 510, 460, 720, 380, 930, 1100, 110, 1120],
            borderColor: 'rgb(75, 192, 192)',
            backgroundColor: 'rgba(75, 192, 192, 0.5)',
            fill: false
        }, {
            label: 'Loss',
            data: [100, 320, 130, 40, 350, 160, 270, 80, 190, 150, 110, 220],
            borderColor: 'rgb(255, 206, 86)',
            backgroundColor: 'rgba(255, 206, 86, 0.5)',
            fill: false
        }, {
            label: 'Refund',
            data: [5, 6, 40, 30, 50, 20, 12, 80, 140, 30, 20, 120],
            borderColor: 'rgb(153, 102, 255)',
            backgroundColor: 'rgba(153, 102, 255, 0.5)',
            fill: false
        }]
    }
})