function validateOtp() {
    var input = document.getElementsByClassName("otp__digit");

    if (document.getElementsByName("otp")[0].value.length != 6) {
        // document.getElementsByName('otp')[0].value = _finalKey;
        // let input = document.getElementsByClassName("otp__digit");
    } else {
        input.classList.add("_ok");
        // document.querySelector("#_otp").classList.replace("_ok", "_notok")
        //  document.querySelector("#_otp").innerText = _finalKey
        // console.log(otp);
        // document.getElementsByName('otp')[0].value = _finalKey;
    }
}
var otp_inputs = document.querySelectorAll(".otp__digit");
var mykey = "0123456789".split("");
// var input = document.getElementsByClassName("otp__digit");
// input.classList.remove("_ok");
otp_inputs.forEach((_) => {
    _.addEventListener("keyup", handle_next_input);
});

function handle_next_input(event) {
    let current = event.target;
    let index = parseInt(current.classList[1].split("__")[2]);
    current.value = event.key;

    if (event.keyCode == 8 && index > 1) {
        current.previousElementSibling.focus();
    }
    if (index < 6 && mykey.indexOf("" + event.key + "") != -1) {
        var next = current.nextElementSibling;
        next.focus();
    }
    var _finalKey = "";
    for (let { value } of otp_inputs) {
        _finalKey += value;
    }
    if (_finalKey.length == 6) {
        document.querySelector("#_otp").classList.replace("_notok", "_ok");

        document
            .querySelector("#_otp")
            .appendChild(`<i class="fa fa-phone"></i>`);

        document.getElementsByName("otp")[0].value = _finalKey;
        let input = document.getElementsByClassName("otp__digit");
        input.classList.add("_ok");
    } else {
        document.querySelector("#_otp").classList.replace("_ok", "_notok");

        document
            .querySelector("#_otp")
            .appendChild(`<i class="fa fa-edit  fa-lg" ></i>`);
        console.log(otp);
        document.getElementsByName("otp")[0].value = _finalKey;
    }
}
$(document).on("click", "#checkContact", function () {
    $("#loginBox").removeClass("showDiv");
    $("#loginBox").addClass("hideDiv");
    // otp div multiline level
    $("#otpBox").addClass("showDiv");
    $("#otpBox").removeClass("hideDiv");
});
