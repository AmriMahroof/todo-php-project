const tasksEl = document.getElementById('tasks');
const form = document.getElementById('task-form');
const titleInput = document.getElementById('title');
const descInput = document.getElementById('description');

async function fetchTasks() {
  try {
    const res = await fetch('/api/tasks.php');
    if (!res.ok) throw new Error('Network error');
    const data = await res.json();
    renderTasks(data.tasks || []);
  } catch (e) {
    tasksEl.innerHTML = '<div class="empty">Failed to load tasks</div>';
    console.error(e);
  }
}

function renderTasks(tasks) {
  if (!tasks.length) {
    tasksEl.innerHTML = '<div class="empty">No tasks — create one!</div>';
    return;
  }
  tasksEl.innerHTML = '';
  tasks.forEach(t => {
    const card = document.createElement('div');
    card.className = 'card';
    const meta = document.createElement('div');
    meta.className = 'meta';
    const h3 = document.createElement('h3');
    h3.textContent = t.title;
    const p = document.createElement('p');
    p.textContent = t.description || '';
    meta.appendChild(h3);
    meta.appendChild(p);

    const btn = document.createElement('button');
    btn.className = 'done';
    btn.textContent = 'Done';
    btn.addEventListener('click', () => markDone(t.id, card));

    card.appendChild(meta);
    card.appendChild(btn);
    tasksEl.appendChild(card);
  });
}

async function markDone(id, cardEl) {
  try {
    const res = await fetch('/api/done.php', {
      method:'POST',
      headers:{'Content-Type':'application/json'},
      body: JSON.stringify({id})
    });
    const data = await res.json();
    if (res.ok) {
      // Remove card from UI
      cardEl.remove();
      // Optionally refresh to ensure latest 5 are shown
      setTimeout(fetchTasks, 300);
    } else {
      alert('Failed: ' + (data.error || 'unknown'));
    }
  } catch (e) {
    alert('Network error');
  }
}

form.addEventListener('submit', async (ev) => {
  ev.preventDefault();
  const title = titleInput.value.trim();
  const description = descInput.value.trim();
  if (!title) return alert('Title required');
  try {
    const res = await fetch('/api/tasks.php', {
      method:'POST',
      headers:{'Content-Type':'application/json'},
      body: JSON.stringify({title, description})
    });
    if (!res.ok) {
      const err = await res.json();
      return alert('Error: ' + (err.error || 'unknown'));
    }
    const data = await res.json();
    titleInput.value = '';
    descInput.value = '';
    // Prepend new task to list
    fetchTasks();
  } catch (e) {
    alert('Network error');
  }
});

// initial load
fetchTasks();
