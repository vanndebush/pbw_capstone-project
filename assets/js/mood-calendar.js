const moodItems = [
  { tanggal: '2026-12-09', judul: 'Morning Routine & Coffee', mood: 'positif', suasana: 'tenang' },
  { tanggal: '2026-12-09', judul: 'Modern Technology', mood: 'netral', suasana: 'fokus' },
  { tanggal: '2026-12-10', judul: 'Healthy Nutrition', mood: 'positif', suasana: 'semangat' },
  { tanggal: '2026-12-15', judul: 'Tugas Menumpuk', mood: 'negatif', suasana: 'lelah' }
];

const moodMonth = document.getElementById('mood-month');
const moodDays = document.getElementById('mood-days');
const moodDetail = document.getElementById('mood-detail');
const shownMonth = new Date();

shownMonth.setDate(1);

const showMoodDetail = items => {
  moodDetail.replaceChildren(...items.map(item => {
    const row = document.createElement('li');

    row.textContent = `${item.judul}: ${item.mood} (${item.suasana})`;
    return row;
  }));
};

const createDay = (date, items) => {
  const day = document.createElement(items.length > 0 ? 'button' : 'div');

  day.className = 'mood-day';
  day.append(String(date));

  if (items.length > 0) {
    const dots = document.createElement('div');

    items.forEach(item => {
      const dot = document.createElement('span');

      dot.className = `mood-dot mood-${item.mood}`;
      dots.append(dot);
    });

    day.type = 'button';
    day.setAttribute('aria-label', `${date}, ${items.length} journal`);
    day.append(dots);
    day.addEventListener('click', () => showMoodDetail(items));
  }

  return day;
};

const renderMoodCalendar = () => {
  const year = shownMonth.getFullYear();
  const month = shownMonth.getMonth();
  const emptyDays = shownMonth.getDay();
  const totalDays = new Date(year, month + 1, 0).getDate();

  moodMonth.textContent = shownMonth.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
  moodDays.replaceChildren();
  moodDetail.replaceChildren();

  for (let i = 0; i < emptyDays; i++) moodDays.append(document.createElement('div'));

  for (let date = 1; date <= totalDays; date++) {
    const key = `${year}-${String(month + 1).padStart(2, '0')}-${String(date).padStart(2, '0')}`;

    moodDays.append(createDay(date, moodItems.filter(item => item.tanggal === key)));
  }
};

const changeMonth = step => {
  shownMonth.setMonth(shownMonth.getMonth() + step);
  renderMoodCalendar();
};

document.getElementById('mood-prev').addEventListener('click', () => changeMonth(-1));
document.getElementById('mood-next').addEventListener('click', () => changeMonth(1));

renderMoodCalendar();