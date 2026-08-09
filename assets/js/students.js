// State configuration mapping
const STATUS_CONFIG = {
  active: { text: "active", className: "badge-status active" },
  inactive: { text: "inactive", className: "badge-status inactive" }
};

// Select all rows in the students table
const rows = document.querySelectorAll("#studentsTableBody tr");

rows.forEach(row => {
  const attendanceCell = row.querySelector(".attendance-val");
  const statusBadge = row.querySelector(".status-badge-container");

  if (attendanceCell && statusBadge) {
    const attendanceNum = parseInt(attendanceCell.textContent);
    
    // Determine state key based on 75% threshold
    const stateKey = attendanceNum < 75 ? "inactive" : "active";
    const state = STATUS_CONFIG[stateKey];

    // Apply values from the config object
    statusBadge.textContent = state.text;
    statusBadge.className = state.className;
  }
});