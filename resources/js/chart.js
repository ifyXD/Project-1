// ===== HELPERS =====
const isMobile = () => window.innerWidth <= 640;
const isTinyMobile = () => window.innerWidth <= 360;

// ===== DATASETS =====
const datasets = {
  vehicles: {
    labels: ['Active', 'Completed', 'Pending'],
    data: [12, 8, 5],
    colors: ['#3498db', '#2ecc71', '#e67e22'],
    title: 'Vehicle Status'
  },
  users: {
    labels: ['Admin', 'Drivers', 'Managers'],
    data: [4, 28, 6],
    colors: ['#6366f1', '#10b981', '#f59e0b'],
    title: 'Users by Role'
  },
  departments: {
    labels: ['HR', 'Operations', 'Sales', 'IT'],
    data: [5, 18, 9, 4],
    colors: ['#ef4444', '#22c55e', '#3b82f6', '#8b5cf6'],
    title: 'Requests by Department'
  }
};

// ===== VEHICLE CHART (DOUGHNUT) =====
let vehicleChart;
const vehicleEl = document.getElementById('vehicleChart');

if (vehicleEl) {
  vehicleChart = new Chart(vehicleEl, {
    type: 'doughnut',
    data: {
      labels: datasets.vehicles.labels,
      datasets: [{
        data: datasets.vehicles.data,
        backgroundColor: datasets.vehicles.colors,
        borderWidth: 0
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: !isTinyMobile(),
      aspectRatio: 1,
      cutout: isTinyMobile() ? '60%' : '65%',
      plugins: {
        title: {
          display: true,
          text: datasets.vehicles.title
        },
        legend: {
          position: isMobile() ? 'bottom' : 'right'
        }
      }
    }
  });

  // ===== SWITCH BUTTONS =====
  document.querySelectorAll('.switch-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      try {
        const key = btn.dataset.target;
        const data = datasets[key];
        if (!data) return;

        // update UI
        document.querySelectorAll('.switch-btn')
          .forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        // update chart safely
        if (vehicleChart && vehicleChart.data && vehicleChart.data.datasets && vehicleChart.data.datasets[0]) {
          vehicleChart.data.labels = data.labels;
          vehicleChart.data.datasets[0].data = data.data;
          vehicleChart.data.datasets[0].backgroundColor = data.colors;
          if (vehicleChart.options && vehicleChart.options.plugins && vehicleChart.options.plugins.title) {
            vehicleChart.options.plugins.title.text = data.title;
          }
        }

        // update external title text if present
        const titleEl = document.getElementById('vehicleChartTitle');
        if (titleEl) { titleEl.textContent = data.title; }

        if (vehicleChart) { vehicleChart.update(); }
      } catch (err) {
        console.error('Error updating vehicle chart on toggle:', err);
      }
    });
  });
}

// ===== MONTHLY CHART (IMPROVED: LINE) =====
let monthlyChart;
const monthlyEl = document.getElementById('monthlyChart');

if (monthlyEl) {
  monthlyChart = new Chart(monthlyEl, {
    type: 'line',
    data: {
      labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
      datasets: [{
        label: 'Trips',
        data: [10, 15, 12, 18, 20, 25],
        borderColor: '#3498db',
        backgroundColor: 'rgba(52,152,219,0.1)',
        fill: true,
        tension: 0.4
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false }
      }
    }
  });
}

// ===== TRIP CHART (STACKED BAR) =====
let tripChart;
const tripEl = document.getElementById('tripChart');

if (tripEl) {
  tripChart = new Chart(tripEl, {
    type: 'bar',
    data: {
      labels: ['Requests'],
      datasets: [
        {
          label: 'Approved',
          data: [20],
          backgroundColor: '#2ecc71'
        },
        {
          label: 'Pending',
          data: [8],
          backgroundColor: '#e67e22'
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      scales: {
        x: { stacked: true },
        y: { stacked: true, beginAtZero: true }
      }
    }
  });
}

// ===== RESPONSIVE UPDATE =====
function updateCharts() {
  const mobile = isMobile();
  const tiny = isTinyMobile();

  if (vehicleChart) {
    vehicleChart.options.plugins.legend.position = mobile ? 'bottom' : 'right';
    vehicleChart.options.maintainAspectRatio = !tiny;
    vehicleChart.options.cutout = tiny ? '60%' : vehicleChart.options.cutout;

    // When on very small screens ensure canvas fills container height
    if (typeof vehicleEl !== 'undefined' && vehicleEl && vehicleEl.parentElement) {
      const parent = vehicleEl.parentElement;
      if (parent && tiny) {
        parent.style.padding = '12px';
        vehicleEl.style.maxHeight = '300px';
        vehicleEl.style.height = 'auto';
      } else if (parent) {
        vehicleEl.style.maxHeight = '';
        vehicleEl.style.height = '';
      }
    }
    vehicleChart.update();
  }
}

window.addEventListener('resize', updateCharts);
updateCharts();
