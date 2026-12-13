function confirmAppointment(id) {
  postForm('../api/admin-confirm_appointment.php', {id}).then(() => location.reload()).catch(error => alert(error.message));
}
function logoutAdmin() {
  postForm('../api/admin_logout.php', {}).then(() => location.href = 'admin_login.html').catch(error => alert(error.message));
}
function cancelAppointment(id) {
  if (confirm('Are you sure you want to cancel this appointment?')) {
    postForm('../api/admin_delete_appointment.php', {id}).then(() => location.reload()).catch(error => alert(error.message));
  }
}
