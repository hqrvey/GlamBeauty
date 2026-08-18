// ── Dropdown Toggle ──
function toggleDropdown(dropId, wrapperId) {
    const drop = document.getElementById(dropId);
    const isOpen = drop.classList.contains('open');

    // Close all open dropdowns first
    document.querySelectorAll('.dropdown, .profile-dropdown').forEach(d => d.classList.remove('open'));

    if (!isOpen) {
        drop.classList.add('open');
    }
}

// ── Mark All Read ──
function clearNotifs(badgeId, dropId, event) {
    event.stopPropagation(); // prevent dropdown from closing
    document.getElementById(badgeId).style.display = 'none';
    document.querySelectorAll(`#${dropId} .unread-dot`).forEach(d => d.remove());
}

// ── Close on outside click ──
document.addEventListener('click', function(e) {
    const isInsideNav = e.target.closest('.nav-icon') || e.target.closest('.admin-profile');
    if (!isInsideNav) {
        document.querySelectorAll('.dropdown, .profile-dropdown').forEach(d => d.classList.remove('open'));
    }
});