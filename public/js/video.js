const videos = [
    { url: "https://www.youtube.com/watch?v=" },
    { url: "https://youtu.be/VIDEO_ID_2" },
    { url: "https://www.youtube.com/watch?v=VIDEO_ID_3" }
];
function extractVideoId(url) {
    const reg = /(?:v=|\.be\/)([a-zA-Z0-9_-]+)/;
    const match = url.match(reg);
    return match ? match[1] : null;
}

function renderVideoCard(video) {
    const id = extractVideoId(video.url);
    const thumbnail = `https://img.youtube.com/vi/${id}/hqdefault.jpg`;

    return `
        <div class="video-card" onclick="window.open('${video.url}', '_blank')">
            <div class="thumb">
                <img src="${thumbnail}" alt="video">
            </div>
            <div class="video-info">
                <h3 class="video-title">YouTube video</h3>
                <p class="video-url">${video.url}</p>
            </div>
        </div>
    `;
}

function loadVideos() {
    let html = "";

    videos.forEach(v => {
        html += renderVideoCard(v);
    });

    document.getElementById("video-container").innerHTML = html;
}

loadVideos();
