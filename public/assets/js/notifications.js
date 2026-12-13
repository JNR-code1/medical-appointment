document.addEventListener('DOMContentLoaded', async () => {
  const status = document.getElementById('page-status'), list = document.getElementById('notifications-list');
  try {
    const data = await getJson('../api/get_notifications.php'); list.replaceChildren();
    if (!data.notifications.length) { status.textContent = 'No new notifications.'; return; }
    status.textContent = '';
    data.notifications.forEach(item => {
      const card = document.createElement('article'), message = document.createElement('p'), date = document.createElement('p');
      card.className = 'appointment'; message.textContent = item.message; date.textContent = item.date; card.append(message, date); list.append(card);
    });
  } catch (error) { status.textContent = error.message; }
});
