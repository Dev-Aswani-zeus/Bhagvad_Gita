// Function to fetch chapters from the backend
async function fetchChapters() {
    try {
      const response = await fetch('http://localhost:5000/api/chapters');
      const chapters = await response.json();
      displayChapters(chapters);
    } catch (error) {
      console.error('Error:', error);
    }
  }
  
  // Function to display chapters in the HTML
  function displayChapters(chapters) {
    const chaptersList = document.getElementById('chapters-list');
    chaptersList.innerHTML = ''; // Clear previous content
  
    chapters.forEach(chapter => {
      const li = document.createElement('li');
      li.textContent = `${chapter.chapter_number}. ${chapter.chapter_name}`;
      chaptersList.appendChild(li);
    });
  }
  
  // Fetch chapters when the page loads
  document.addEventListener('DOMContentLoaded', fetchChapters);