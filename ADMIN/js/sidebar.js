function toggleSidebar(){
    // I-open or i-close ang sidebar
    document.getElementById("sidebar").classList.toggle("active");

    //iusog yung content kapag may sidebar na
    document.getElementById("mainWrapper").classList.toggle("shift");
}