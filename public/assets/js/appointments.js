document.addEventListener('DOMContentLoaded', loadAppointments);
function makeField(label, value, type, name) {
  const wrapper = document.createElement('label'); wrapper.append(document.createTextNode(label));
  const input = document.createElement('input'); input.type = type; input.name = name; input.value = value; input.required = true; wrapper.append(input);
  return wrapper;
}
async function loadAppointments() {
  const list = document.getElementById('appointments-list'), status = document.getElementById('page-status');
  list.replaceChildren();
  try {
    const data = await getJson('../api/get_appointments.php');
    if (!data.appointments.length) { status.textContent = 'No appointments yet.'; return; }
    status.textContent = '';
    data.appointments.forEach(app => {
      const card = document.createElement('article'); card.className = 'appointment';
      [['Name', app.full_name], ['Guardian', app.guardian], ['Date', app.app_date], ['Time', app.time], ['Contact', app.contacts], ['Status', app.status]].forEach(([label, value]) => {
        const p = document.createElement('p'), strong = document.createElement('strong'); strong.textContent = `${label}: `; p.append(strong, document.createTextNode(value ?? '')); card.append(p);
      });
      if (app.status !== 'Confirmed') {
        const form = document.createElement('form'); form.setAttribute('aria-label', `Reschedule appointment ${app.id}`);
        const date = makeField('New date', app.app_date, 'date', 'app_date'), time = makeField('New time', app.time, 'time', 'time');
        const save = document.createElement('button'); save.textContent = 'Save new time'; form.append(date, time, save);
        form.addEventListener('submit', async event => {
          event.preventDefault(); const values = Object.fromEntries(new FormData(form).entries());
          try { await postForm('../api/update_appointments.php', {id:app.id, ...values}); status.textContent = 'Appointment updated.'; await loadAppointments(); }
          catch (error) { status.textContent = error.message; }
        });
        const cancel = document.createElement('button'); cancel.type='button'; cancel.className='danger'; cancel.textContent='Cancel appointment';
        cancel.addEventListener('click', async () => { if (!confirm('Cancel this appointment?')) return; try { await postForm('../api/delete_appointments.php', {id:app.id}); await loadAppointments(); } catch(error) { status.textContent=error.message; } });
        card.append(form, cancel);
      }
      list.append(card);
    });
  } catch (error) { status.textContent = error.message; }
}
