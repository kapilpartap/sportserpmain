new Chart(document.getElementById("companyChart"), {
  type: "line",
  data: {
    labels: ["2016", "2017", "2018", "2019"],
    datasets: [
      {
        label: "Paris",
        data: [40, 100, 150, 200],
        backgroundColor: "rgba(244, 162, 97, 0.5)",
        borderColor: "rgba(244, 162, 97, 1)",
        fill: true,
        tension: 0.4,
      },
      {
        label: "Bangkok",
        data: [280, 250, 240, 230],
        backgroundColor: "rgba(42, 157, 143, 0.5)",
        borderColor: "rgba(42, 157, 143, 1)",
        fill: true,
        tension: 0.4,
      },
      {
        label: "San Francisco",
        data: [50, 90, 200, 270],
        backgroundColor: "rgba(157, 78, 221, 0.5)",
        borderColor: "rgba(157, 78, 221, 1)",
        fill: true,
        tension: 0.4,
      },
    ],
  },
  options: {
    responsive: true,
    maintainAspectRatio: true,
    aspectRatio: 1, // This makes width = height (1:1 ratio)
    plugins: {
      legend: {
        position: "bottom",
        labels: {
          usePointStyle: true,
          pointStyle: "circle",
          boxWidth: 12,
        },
      },
    },
    scales: {
      y: {
        stacked: true,
        beginAtZero: true,
      },
      x: {
        stacked: true,
      },
    },
  },
});

// Statistics - Donut Chart
new Chart(document.getElementById("donutChart"), {
  type: "doughnut",
  data: {
    labels: [
      "KFC",
      "FIAT-Chrysler LLC",
      "KLM",
      "Aeroflot",
      "Lukoil",
      "American Express",
      "Daimler",
      "Other",
    ],
    datasets: [
      {
        data: [10, 10, 15, 10, 10, 15, 20, 10],
        backgroundColor: [
          "#e63946",
          "#f4a261",
          "#9d4edd",
          "#06d6a0",
          "#118ab2",
          "#c77dff",
          "#80ed99",
          "#d3d3d3",
        ],
      },
    ],
  },
  options: {
    responsive: true,
    maintainAspectRatio: true,
    aspectRatio: 1, // This makes width = height (1:1 ratio)
    plugins: {
      legend: {
        position: "bottom",
        labels: {
          usePointStyle: true,
          pointStyle: "circle",
          boxWidth: 12,
        },
      },
    },
    scales: {
      y: {
        stacked: true,
        beginAtZero: true,
      },
      x: {
        stacked: true,
      },
    },
  },
});

window.addEventListener("resize", function () {
  refresh_graphs();
});

function refresh_graphs() {
  let sidebar = document.querySelector(".sidebar");
  let sss = document.querySelector(".sss");
  let nav = document.querySelector(".upper_nav");
  let computedWidth = window.getComputedStyle(sidebar).width;

  function repeatFunctionWithInterval(intervalInSeconds, durationInSeconds) {
    const intervalMs = intervalInSeconds * 1000;
    const durationMs = durationInSeconds * 1000;
    const startTime = performance.now();

    const intervalId = setInterval(() => {
      let computedWidth = window.getComputedStyle(sidebar).width;
      sss.style.paddingLeft = computedWidth;
      nav.style.marginLeft = computedWidth;
      nav.style.width = `calc(100% - ${computedWidth})`;
      console.log("hi");
    }, intervalMs);

    setTimeout(() => {
      clearInterval(intervalId);
      console.log("Repeating function completed.");
    }, durationMs);
  }

  // Example usage:
  function myFunction() {
    console.log("Function executed.");
  }

  repeatFunctionWithInterval(0.01, 1.5);
}

refresh_graphs();







const mediaQuery = window.matchMedia("(max-width: 1100px)");

function handleMediaQueryChange(e) {
  if (e.matches) {
    // The media query is active (screen width is 1100px or less)
    // colapse_sidebar();/
  } else {
    console.log("Screen is greater than 1100px. Media query is inactive.");
    // open_sidebar();
  }
}

// 1. Add the event listener for changes to the media query state
mediaQuery.addEventListener("change", handleMediaQueryChange);

// 2. Call the function once initially to check the current state on page load
handleMediaQueryChange(mediaQuery);

// You can test this by resizing your browser window.




