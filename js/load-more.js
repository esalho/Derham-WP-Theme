document.addEventListener("DOMContentLoaded", function () {
  const button = document.getElementById("load-more-btn");
  const container = document.getElementById("posts-container");
  const noMoreMessage = document.getElementById("no-more-posts");

  if (!button || !container) return;

  button.addEventListener("click", function () {
    const page = parseInt(button.dataset.page, 10);

    button.textContent = "Loading...";
    button.disabled = true;

    fetch(loadMoreData.ajaxUrl, {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: new URLSearchParams({
        action: "load_more_posts",
        nonce: loadMoreData.nonce,
        page: page,
      }),
    })
      .then((response) => response.json())
      .then((data) => {
        if (data.success) {
          container.insertAdjacentHTML("beforeend", data.data.html);

          if (data.data.has_more) {
            button.dataset.page = page + 1;
            button.textContent = "Load More";
            button.disabled = false;
          } else {
            button.style.display = "none";
            if (noMoreMessage) {
              noMoreMessage.style.display = "block";
            }
          }
        }
      })
      .catch((error) => {
        console.error("Error loading posts:", error);
        button.textContent = "Error — try again";
        button.disabled = false;
      });
  });
});
