document.addEventListener('DOMContentLoaded', () => {

    const ctx = document.getElementById('pieChart');

    if (!ctx) return;

    const labels = JSON.parse(ctx.dataset.labels);
    const values = JSON.parse(ctx.dataset.values);

    new window.Chart(ctx, {
        type: 'pie',

        data: {
            labels: labels,
            datasets: [{
                data: values
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false
        }

    });

});
