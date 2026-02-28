let attendanceRecords = [];

function handleAttendance(event) {
  event.preventDefault();

  const role = document.getElementById("role").value;
  const name = document.getElementById("studentName").value;
  const semester = document.getElementById("semester").value;
  const batch = document.getElementById("batch").value;
  const time = document.getElementById("time").value;

  const statusText = document.getElementById("attendanceStatus");

  if (name && semester && batch && time && role) {
    const status = "Attendance Confirmed";
    statusText.textContent = status;
    statusText.style.color = "green";

    const record = {
      role,
      name,
      semester,
      batch,
      time,
      status,
    };

    attendanceRecords.push(record);
    updateAttendanceTable();
    document.getElementById("attendanceForm").reset();
  } else {
    statusText.textContent = "Attendance Not Confirmed - Please fill all fields";
    statusText.style.color = "red";
  }

  return false;
}

function updateAttendanceTable() {
  const tbody = document.getElementById("attendanceTable").getElementsByTagName("tbody")[0];
  tbody.innerHTML = ""; // Clear existing rows

  const recent = attendanceRecords.slice(-10); // Show last 10

  recent.forEach((record, index) => {
    const row = document.createElement("tr");

    row.innerHTML = `
      <td>${attendanceRecords.length - recent.length + index + 1}</td>
      <td>${record.role}</td>
      <td>${record.name}</td>
      <td>${record.semester}</td>
      <td>${record.batch}</td>
      <td>${record.time}</td>
      <td>${record.status}</td>
    `;

    tbody.appendChild(row);
  });
}