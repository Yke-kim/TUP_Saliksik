document.addEventListener('DOMContentLoaded', () => {
    const popup = document.getElementById("notification-popup");
    const notifList = document.getElementById("notif-list");
    const notifCount = document.getElementById("notif-count");
    const closeBtn = document.getElementById("close-popup");

    notifCount.classList.add("hidden");
    notifCount.textContent = "";

    let lastFetchedIds = new Set();

    async function fetchNotifications(showPopupOnNew = false) {
        try {
            const res = await fetch("/notifications/fetch");
            const data = await res.json();
            notifList.innerHTML = "";

            if (!data.length) {
                notifList.innerHTML = "<li class='text-center py-2'>No new notifications 🎉</li>";
                notifCount.classList.add("hidden");
                notifCount.textContent = "";
                return;
            }

            // Update unread badge
            const unreadCount = data.filter(n => !n.is_read).length;
            if (unreadCount > 0) {
                notifCount.textContent = unreadCount;
                notifCount.classList.remove("hidden");
            } else {
                notifCount.textContent = "";
                notifCount.classList.add("hidden");
            }

            let newUnreadFound = false;

            data.forEach(n => {
                if (!lastFetchedIds.has(n.id) && !n.is_read) newUnreadFound = true;

                const li = document.createElement("li");
                li.classList.add("notification-item", n.is_read ? "read" : "unread");
                li.dataset.id = n.id;

                // Build content safely
                const contentDiv = document.createElement("div");
                contentDiv.classList.add("notification-content");
                contentDiv.style.display = "none";

                // Add content text/html
                const contentInner = document.createElement("div");
                contentInner.innerHTML = n.content || "";
                contentDiv.appendChild(contentInner);

                // Add link if exists
                if (n.link) {
                    const linkDiv = document.createElement("div");
                    linkDiv.classList.add("mt-2");
                    const a = document.createElement("a");
                    a.href = n.link;
                    a.classList.add("notif-link");
                    // Use dynamic label from backend or fallback
                    a.textContent = n.link_label || "Click here to view";
                    linkDiv.appendChild(a);
                    contentDiv.appendChild(linkDiv);
                }

                // Add timestamp
                const metaDiv = document.createElement("div");
                metaDiv.classList.add("notification-meta");
                metaDiv.innerHTML = `<small>${new Date(n.datetime).toLocaleString()}</small>`;
                contentDiv.appendChild(metaDiv);

                li.innerHTML = `<div class="notification-title"><strong>${n.title}</strong></div>`;
                li.appendChild(contentDiv);

                // Expand/collapse & mark as read
                li.addEventListener("click", async () => {
                    const isVisible = contentDiv.style.display === "block";
                    contentDiv.style.display = isVisible ? "none" : "block";

                    if (!n.is_read) {
                        await markAsReadOne(n.id, li);
                        n.is_read = true;
                        lastFetchedIds.add(n.id);
                    }
                });

                notifList.appendChild(li);
                lastFetchedIds.add(n.id);
            });

            if (showPopupOnNew && newUnreadFound) {
                popup.classList.add("visible");
            }

        } catch (err) {
            console.error("Notification fetch failed:", err);
        }
    }

    async function markAsReadOne(id, element) {
        try {
            const res = await fetch(`/notifications/mark-read/${id}`, {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                },
            });

            const data = await res.json();
            if (data.success) {
                element.classList.remove("unread");
                element.classList.add("read");

                const current = parseInt(notifCount.textContent || "0", 10);
                const newCount = Math.max(0, current - 1);
                notifCount.textContent = newCount || "";
                if (newCount === 0) notifCount.classList.add("hidden");
            }
        } catch (err) {
            console.error("Failed to mark as read:", err);
        }
    }

    const bellWrapper = document.querySelector(".breadcrumb-bell-wrapper");
    if (bellWrapper && popup) {
        bellWrapper.addEventListener("click", e => {
            e.preventDefault();
            popup.classList.toggle("visible");
        });
    }

    if (closeBtn) {
        closeBtn.addEventListener("click", () => popup.classList.remove("visible"));
    }

    document.addEventListener("click", e => {
        if (popup.classList.contains("visible") && !popup.contains(e.target) && !bellWrapper.contains(e.target)) {
            popup.classList.remove("visible");
        }
    });

    fetchNotifications();
    setInterval(fetchNotifications, 60000);
});
