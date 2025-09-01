
// window.addEventListener("resize", function () {
//   refresh_graphs();
// });

// function refresh_graphs() {
//   let sidebar = document.querySelector(".side_menus");
//   let sss = document.querySelector(".sss");
//   let nav = document.querySelector(".nav");
//   // let computedWidth = window.getComputedStyle(sidebar).width;

//   function repeatFunctionWithInterval(intervalInSeconds, durationInSeconds) {
//     const intervalMs = intervalInSeconds * 1000;
//     const durationMs = durationInSeconds * 1000;
//     const startTime = performance.now();

//     const intervalId = setInterval(() => {
//       let computedWidth = window.getComputedStyle(sidebar).width;
//       sss.style.paddingLeft = computedWidth;
//       nav.style.marginLeft = computedWidth;
//       nav.style.width = `calc(100% - ${computedWidth})`;
//     //   console.log("hi");
//     }, intervalMs);

//     setTimeout(() => {
//       clearInterval(intervalId);
//       console.log("Repeating function completed.");
//     }, durationMs);
//   }

//   // Example usage:
//   function myFunction() {
//     console.log("Function executed.");
//   }

//   repeatFunctionWithInterval(0.01, 1.5);

  
// }

// refresh_graphs();



// function colapse_sidebar() {
//   let sidebar = document.querySelector(".sidebar");
//   let profile_details = document.querySelector(".profile_details");
//   let sidebar_list_items = document.querySelectorAll(".side_menus li");
//   let hamburger = document.querySelector(".dropdown");
//   let lower_side_menus = document.querySelector(".lower_side_menus");

//   document.querySelector(".pos_dropdown").style.height = "0px";
//   document.querySelector(".inventory_dropdown").style.height = "0px";
//   sidebar.style.width = "70px";

//   profile_details.classList.remove("d-flex");
//   profile_details.classList.add("d-none");

//   sidebar_list_items.forEach((item) => {
//     item.classList.remove("ps-5");
//     item.classList.add("px-4");
//     let link = item.querySelector("a");
//     if (link) {
//       let textSpan = link.querySelector("span:not(.icon)");
//       if (textSpan) {
//         textSpan.style.display = "none";
//       }
//     }

//     let p = item.querySelector("p");
//     if (p) {
//       p.classList.add("d-none");
//     }
//   });

//   hamburger.classList.add("mx-3");

//   let lowerSideMenuLink = lower_side_menus.querySelector("a");
//   if (lowerSideMenuLink) {
//     lowerSideMenuLink.dataset.originalHtml = lowerSideMenuLink.innerHTML;
//     lowerSideMenuLink.innerHTML =
//       '<i class="fa-solid fa-question text-white ms-2 me-3 fs-7"></i>';
//     lower_side_menus.classList.remove("ps-5");
//     lower_side_menus.classList.add("ps-4");
//   }

//   refresh_graphs();
// }

// function open_sidebar() {
//   let sidebar = document.querySelector(".sidebar");
//   let profile_details = document.querySelector(".profile_details");
//   let sidebar_list_items = document.querySelectorAll(".side_menus li");
//   let hamburger = document.querySelector(".dropdown");
//   let lower_side_menus = document.querySelector(".lower_side_menus");

//   sidebar.style.width = "250px";

//   profile_details.classList.remove("d-none");
//   profile_details.classList.add("d-flex");

//   sidebar_list_items.forEach((item) => {
//     item.classList.remove("px-4");
//     item.classList.add("ps-5");
//     let link = item.querySelector("a");
//     if (link) {
//       let textSpan = link.querySelector("span:not(.icon)");
//       if (textSpan) {
//         textSpan.style.display = "";
//       }
//     }

//     let p = item.querySelector("p");
//     if (p) {
//       p.classList.remove("d-none");
//     }
//   });

//   hamburger.classList.remove("mx-3");

//   let lowerSideMenuLink = lower_side_menus.querySelector("a");
//   if (lowerSideMenuLink) {
//     if (lowerSideMenuLink.dataset.originalHtml) {
//       lowerSideMenuLink.innerHTML = lowerSideMenuLink.dataset.originalHtml;
//     } else {
//       lowerSideMenuLink.innerHTML = "<span>Help & Support</span>";
//     }
//     lower_side_menus.classList.remove("ps-4");
//     lower_side_menus.classList.add("ps-5");
//   }

//   refresh_graphs();
// }

// function toggle_sidebar() {
//   let sidebar = document.querySelector(".sidebar");
//   if (sidebar.style.width === "70px") {
//     open_sidebar();
//   } else {
//     colapse_sidebar();
//   }
// }

// const mediaQuery = window.matchMedia("(max-width: 1100px)");

// function handleMediaQueryChange(e) {
//   if (e.matches) {
//     // The media query is active (screen width is 1100px or less)
//     colapse_sidebar();
//   } else {
//     console.log("Screen is greater than 1100px. Media query is inactive.");
//     open_sidebar();
//   }
// }

// // 1. Add the event listener for changes to the media query state
// mediaQuery.addEventListener("change", handleMediaQueryChange);

// // 2. Call the function once initially to check the current state on page load
// handleMediaQueryChange(mediaQuery);

// // You can test this by resizing your browser window.

// function toggle_inventory() {
//   let inventory_dropdown = document.querySelector(".inventory_dropdown");
//   inventory_dropdown.style.overflow = "hidden";
//   inventory_dropdown.style.transition = "0.3s ease";
//   let computedHeight = window.getComputedStyle(inventory_dropdown).height;

//   if (computedHeight === "0px") {
//     inventory_dropdown.style.height = "300px";
//     document.querySelector(".pos_dropdown").style.height = "0px";
//     document.querySelector(".settings_dropdown").style.height = "0px";
//     document.querySelector(".branch_dropdown").style.height = "0px";
//     document.querySelector(".master_data_dropdown").style.height = "0px";
//   } else {
//     inventory_dropdown.style.height = "0px";
//   }
// }

// function toggle_pos() {
//   let pos_dropdown = document.querySelector(".pos_dropdown");
//   pos_dropdown.style.overflow = "hidden";
//   pos_dropdown.style.transition = "0.2s ease";
//   let computedHeight = window.getComputedStyle(pos_dropdown).height;

//   if (computedHeight === "0px") {
//     pos_dropdown.style.height = "80px";
//     document.querySelector(".inventory_dropdown").style.height = "0px";
//     document.querySelector(".settings_dropdown").style.height = "0px";
//   } else {
//     pos_dropdown.style.height = "0px";
//   }
// }
// function toggle_branch() {
//   let branch_dropdown = document.querySelector(".branch_dropdown");
//   branch_dropdown.style.overflow = "hidden";
//   branch_dropdown.style.transition = "0.2s ease";
//   let computedHeight = window.getComputedStyle(branch_dropdown).height;

//   if (computedHeight === "0px") {
//     branch_dropdown.style.height = "80px";
//     document.querySelector(".inventory_dropdown").style.height = "0px";
//     document.querySelector(".settings_dropdown").style.height = "0px";
//   } else {
//     branch_dropdown.style.height = "0px";
//   }
// }

// function toggle_settings() {
//   let pos_dropdown = document.querySelector(".settings_dropdown");
//   pos_dropdown.style.overflow = "hidden";
//   pos_dropdown.style.transition = "0.6s ease";
//   let computedHeight = window.getComputedStyle(pos_dropdown).height;
  

//   if (computedHeight === "0px") {
//     pos_dropdown.style.height = "320px";
//     document.querySelector(".inventory_dropdown").style.height = "0px";
//     document.querySelector(".pos_dropdown").style.height = "0px";
//   } else {
//     pos_dropdown.style.height = "0px";
//   }
// }
// function toggle_master_data() {
//   let master_data_dropdown = document.querySelector(".master_data_dropdown");
//   master_data_dropdown.style.overflow = "hidden";
//   master_data_dropdown.style.transition = "0.3s ease";
//   let computedHeight = window.getComputedStyle(master_data_dropdown).height;

//   if (computedHeight === "0px") {
//     master_data_dropdown.style.height = "240px";
//     document.querySelector(".inventory_dropdown").style.height = "0px";
//     document.querySelector(".settings_dropdown").style.height = "0px";
//   } else {
//     master_data_dropdown.style.height = "0px";
//   }
// }

// toggle_inventory();
// toggle_pos();
// toggle_settings();
// toggle_branch();
// toggle_master_data();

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


