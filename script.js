function confirmBooking() {
    let name = document.getElementById("name").value;
    let email = document.getElementById("email").value;
    let date = document.getElementById("date").value;
    let guests = document.getElementById("guests").value;
    let time = document.getElementById("time").value;

    if (name == "" || email == "" || date == "" || guests == "" || time == "") {
        alert("Please fill all required fields!");
    }
    else if (guests < 1) {
        alert("Please enter valid number of guests!");
    }
    else {
        alert(
            "Booking Confirmed!\n\n" +  "Name: " + name + "\n" + "Email: " + email + "\n" + "Date: " + date + "\n" +
            "Guests: " + guests + "\n" + "Time: " + time
        );
    }
}
