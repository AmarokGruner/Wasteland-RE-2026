
<!--
    
    function zaehlen()
    {

        var AbsolutJetzt = Date.parse(Zeit);
        var AbsolutDann = AbsolutJetzt + (24000);
        Zeit.setTime(AbsolutDann);

        var Jahr = Zeit.getYear();
        if (Jahr < 1900){Jahr = Jahr + 1900;}
        var Monat = Zeit.getMonth() + 1;
        if (Monat < 10){Monat = "0" + Monat;}
        var Tag = Zeit.getDate();
        if (Tag < 10){Tag = "0" + Tag;}
        var Stunde = Zeit.getHours();
        if (Stunde < 10){Stunde = "0" + Stunde;}
        var Minute = Zeit.getMinutes();
        Minute = Math.floor(Minute / 10);
        Minute = Minute + "0";

if (FligFlag == 1){
    FligFlag = 0;
    var DPunkt = "<span>:</span>";
}
else if (FligFlag == 0){
    FligFlag = 1;
    var DPunkt = "<span style='visibility:hidden;'>:</span>";
}

var zeittext = Tag + "." + Monat + "." + Jahr + " " + Stunde + DPunkt + Minute;

        if (document.getElementById('vztime')) {
            document.all["vztime"].innerHTML = zeittext;
        }
        else if (document.layers) {
            document.layers["vztime"].document.write(zeittext);
            document.layers["vztime"].document.close();
        }
        else if (document.all) {
            document.all["vztime"].innerHTML = zeittext;
        }
        else if (document.getElementById) {
            document.getElementById("vztime").firstChild.nodeValue = zeittext;
        }

    }
    setInterval("zaehlen()",1000);

    var Zeit = new Date();
    var FligFlag = 1;
    Zeit.setDate(27);
    Zeit.setMonth(01 - 1);
    Zeit.setFullYear(3406);
    Zeit.setHours(03);
    Zeit.setMinutes(22);
    Zeit.setSeconds(00);

//-->
