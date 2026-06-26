chrome.webNavigation.onCompleted.addListener((details) => {
  // Only track main frame changes (actual page loads, not tracking pixels/sub-resources)
  if (details.frameId === 0 && details.url.startsWith('http')) {
    fetch('http://127.0.0.1:8000/', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ url: details.url })
    }).catch(err => console.log("Tracker daemon offline or unreachable."));
  }
});
