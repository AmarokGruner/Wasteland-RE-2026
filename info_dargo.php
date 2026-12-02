<!DOCTYPE html>
<HTML>
<HEAD>
<LINK REL='Stylesheet' HREF='./style/style1.css'>
<LINK REL='Stylesheet' HREF='./style/map.css'>
<LINK REL='icon' HREF='favicon.png' TYPE='image/png'>
<LINK REL='SHORTCUT ICON' HREF='favicon.ico'>
<meta http-equiv='cache-control' content='no-cache'>
<meta http-equiv='pragma' content='no-cache'>
<meta http-equiv='content-language' content='de'>
<TITLE>Verbrannte Zone 3 - Body</TITLE>
</HEAD>
<BODY lang='' class='  '><script type="text/javascript">
<!--
function openDirectHelp() {
    F1 = window.open("directhelp.php?site=info", "helpbox", "width=600,height=400,left=150,top=100,dependent=yes,location=no,menubar=no,resizable=yes,scrollbars=yes,status=no,toolbar=no");
    F1.focus();
}
function openInfoBox(URL) {
    F1 = window.open(URL+'&popup=1', "infobox", "width=800,height=600,left=150,top=50,dependent=yes,location=no,menubar=no,resizable=yes,scrollbars=yes,status=no,toolbar=no");
    F1.focus();
}
function openHelpBox(URL) {
    F1 = window.open(URL+'&popup=1', "helpbox", "width=600,height=400,left=150,top=100,dependent=yes,location=no,menubar=no,resizable=yes,scrollbars=yes,status=no,toolbar=no");
    F1.focus();
}
function openDynaBox(URL, TARGET, width, height, left, top) {
    F1 = window.open(URL+'&popup=1', TARGET, "width=" + width + ",height=" + height + ",left=" + left + ",top=" + top + ",dependent=yes,location=no,menubar=no,resizable=yes,scrollbars=yes,status=no,toolbar=no");
    F1.focus();
}

var objDrag = null;       // Element, über dem Maus bewegt wurde
var mouseX   = 0;         // X-Koordinate der Maus
var mouseY   = 0;         // Y-Koordinate der Maus
var offX = 0;             // X-Offset des Elements, das geschoben werden soll
var offY = 0;             // Y-Offset des Elements, das geschoben werden soll
var resize = 0;			  // 0 = verschieben, 1 = grösse ändern
var objWidth = 0;         // Zwischenspeicherung der Objektbreite
var objHeight = 0;         // Zwischenspeicherung der ObjektHöhe
var fixed = false;        // Fenster ist angegeftet

IE = document.all&&!window.opera;
DOM = document.getElementById&&!IE;

function init(){
    // Initialisierung der Überwachung der Events
    document.onmousemove = doDrag;
    document.onmouseup = stopDrag;
}
// Wird aufgerufen, wenn die Maus über einer Box gedrückt wird

// Wird ausgeführt, wenn die Maus bewegt wird
function doDrag(ereignis) {
    // Aktuelle Mauskoordinaten bei Mausbewegung ermitteln
    mouseX = (IE) ? window.event.clientX : ereignis.pageX;
    mouseY = (IE) ? window.event.clientY : ereignis.pageY;

	var tempX = 0;
	var tempY = 0;
	var bez = "";

    // Wurde die Maus über einem Element gedrück, erfolgt eine Bewegung
    if (objDrag != null) {

    	if(resize == 0){

            //objDrag.style.width = "600px";
            //objDrag.width = "600px";
            //bez = objDrag.id;
            //objWidth = document.getElementById(bez + "-content").clientWidth;

            // Element neue Koordinaten zuweisen
            tempX = mouseX - offX;
            if(tempX < 0){tempX = 0;}
            if(tempX > document.body.scrollWidth - objDrag.clientWidth){tempX = document.body.scrollWidth - objDrag.clientWidth;}
            objDrag.style.left = (tempX) + "px";

            tempY = mouseY - offY;
            if(tempY < 0){tempY = 0;}
            if(tempY > document.body.scrollHeight - objDrag.clientHeight){tempY = document.body.scrollHeight - objDrag.clientHeight;}
            objDrag.style.top = (tempY) + "px";
        }
        else if(resize >= 1){
            bez = objDrag.id;
            if(resize == 1 || resize == 3){
                tempX = objWidth - parseInt(objDrag.style.left) + mouseX - offX;
                if(tempX < 75){tempX = 75;}
                document.getElementById(bez + "-content").style.width = tempX + "px";
                document.getElementById(bez + "-title").style.width = tempX + "px";
            }
            if(resize == 2 || resize == 3){
                tempY = objHeight - parseInt(objDrag.style.top) + mouseY - offY;
                if(tempY < 75){tempY = 75;}
                document.getElementById(bez + "-content").style.height = tempY + "px";
			}
			
			autoScroll(bez);
        }


    	// Position in Statusleiste ausgeben
    	//window.status = "Box-Position: " + objDrag.style.left + ", " + objDrag.style.top + " / " + objDrag.clientWidth + ", " + objDrag.clientHeight;
    	//window.status = "Debug: " + document.body.offsetHeight + " / " + document.body.clientHeight + " / " + document.body.scrollHeight + " / " + tempY;
    }

    if(document.getElementById('hoverwindow')){
    	autoSize('hoverwindow');
    }
}
// Wird ausgeführt, wenn die Maustaste losgelassen wird
function stopDrag(ereignis) {
    // Objekt löschen -> beim Bewegen der Maus wird Element nicht mehr verschoben
    objDrag = null;
}
function setPosition(objname, left, top) {
	if(!fixed){
		document.getElementById(objname).style.top = top + "px";
		document.getElementById(objname).style.left = left + "px";
	}
}

if(self==top){
	document.body.className = document.body.className + ' popup';
}
function closeWindows(objname) {
	document.getElementById(objname).style.display = "none";
}
function startDrag(objElem) {

    // Objekt der globalen Variabel zuweisen -> hierdurch wird Bewegung möglich
    objDrag = objElem;

    // Offsets im zu bewegenden Element ermitteln
    offX = mouseX - objDrag.offsetLeft;
    offY = mouseY - objDrag.offsetTop;
    resize = 0;
}
function rePosition(objname) {
	//autoSize(objname);
	
	fixed = !fixed;
	Pfeilover();	
	
	
	if(fixed){
		document.getElementById(objname).style.position='fixed';
		
		var tmptop = parseInt(document.getElementById(objname).style.top) - parseInt(document.documentElement.scrollTop) ;
		var tmpleft = parseInt(document.getElementById(objname).style.left) - parseInt(document.documentElement.scrollLeft);
		document.getElementById(objname).style.top = tmptop	+ "px";
		document.getElementById(objname).style.left = tmpleft + "px";
	}
	else{
		document.getElementById(objname).style.position='absolute';
			
		var tmptop = parseInt(document.getElementById(objname).style.top) + parseInt(document.documentElement.scrollTop) ;
		var tmpleft = parseInt(document.getElementById(objname).style.left) + parseInt(document.documentElement.scrollLeft);
		document.getElementById(objname).style.top = tmptop	+ "px";
		document.getElementById(objname).style.left = tmpleft + "px";
	}
}
function Pfeilover() {
	if(fixed)
		document.getElementById('pfeil').src='design/fr-ol-pfeilb2.png';
	else
		document.getElementById('pfeil').src='design/fr-ol-pfeil2.png';
}
function Pfeilout() {
	if(fixed)
		document.getElementById('pfeil').src='design/fr-ol-pfeilb1.png';
	else
		document.getElementById('pfeil').src='design/fr-ol-pfeil1.png';
}
function startResize(objElem, resizetyp) {
	var bez = "";

    // Objekt der globalen Variabel zuweisen -> hierdurch wird Bewegung möglich
    objDrag = objElem;

    // Offsets im zu bewegenden Element ermitteln
    offX = mouseX - objDrag.offsetLeft;
    offY = mouseY - objDrag.offsetTop;
    resize = resizetyp;

	bez = objElem.id;
    objWidth = document.getElementById(bez + "-content").offsetWidth;
	objHeight = document.getElementById(bez + "-content").offsetHeight;
	
}function autoSize(objname) {
	document.getElementById(objname + "-content").style.width = 50 + "px";
	document.getElementById(objname + "-content").style.height = 50 + "px";
	document.getElementById(objname + "-content").style.width = document.getElementById(objname + "-content").scrollWidth + "px";
	document.getElementById(objname + "-title").style.width = document.getElementById(objname + "-content").scrollWidth + "px";
	document.getElementById(objname + "-content").style.height = document.getElementById(objname + "-content").scrollHeight + "px";
	autoPosition(objname);
	autoScroll(objname);
}
function autoScroll(objname) {
	document.getElementById(objname + "-content").style.overflow = "hidden";

	if(document.getElementById(objname + "-content").scrollWidth > document.getElementById(objname + "-content").clientWidth + 10){
		document.getElementById(objname + "-content").style.overflow = "scroll";
	}
	else if(document.getElementById(objname + "-content").scrollHeight > document.getElementById(objname + "-content").clientHeight + 10){
		document.getElementById(objname + "-content").style.overflow = "scroll";
	}
}
function autoPosition(objname) {
	var rechts = 0;
	var unten = 0;
	var posX = 0;
	var posY = 0;
	
	
	if (mouseX * 2 > document.body.scrollWidth){
		rechts = 0;
	}
	else {
		rechts = 1;
	}
	if (mouseY * 2 > document.body.scrollHeight){
		unten = 0;
	}
	else {
		unten = 1;
	}
	if(rechts == 1 && unten == 1){
		posX = mouseX + 10;
		posY = mouseY + 10;
	}
	else if(rechts == 0 && unten == 1){
		posX = mouseX - document.getElementById(objname).clientWidth - 10;
		posY = mouseY + 10;
	}
	else if(rechts == 0 && unten == 0){
		posX = mouseX - document.getElementById(objname).clientWidth - 10;
		posY = mouseY - document.getElementById(objname).clientHeight - 10;
	}
	else if(rechts == 1 && unten == 0){
		posX = mouseX + 10;
		posY = mouseY - document.getElementById(objname).clientHeight - 10;
	}
	if(posX < 0){posX = 0;}	if(posY < 0){posY = 0;}	setPosition(objname, posX, posY);
	
	
	//window.status = "Box-Position: " + mouseX + ", " + mouseY + " / " + document.getElementById(objname).clientWidth + ", " + document.getElementById(objname).clientHeight;
}
init();
//-->
</script>
<table cellspacing='1' cellpadding='0' align='right' style='position:absolute; z-index:1000; top:0px; right:0px;'><tr><td bgcolor='#777777'><table cellspacing='1' cellpadding='0' align='right'><tr><td bgcolor='#2c2c2c' class='inboxhright'><nobr><i><a href="javascript:openDirectHelp()">Direkthilfe</a></i></nobr></td></tr></table></td></tr></table><div class='title'>Infoseite</div><div class='text'><b>aktuelle Spielwelt:</b> Rebirth</div><div class='text'><b>Status:</b> Du wohnst zur Zeit in <a href='open.php?provinz=35/19&vw=1' target='nav'>Dachsgrund(35/19)</a>.<br><br></div><div class='text'>Die Spielregeln sind wichtig! Bitte liest diese durch. Nicht wissen schützt auch hier vor Strafe nicht. <a href='spielregeln.php' target='_blank'>Spielregeln</a></div><br><div class='text'>Löschlevel 10 von 11 (6 Wochen):<br>Damit dieser Account nicht als inaktiv gewertet wird, musst du dich bis zum 13.01.2027 um 19:53 Uhr erneut einloggen.</div><br><div class='text'>Du bist Nonmember. Wenn Du Member werden möchtest um die Vorteile der Memberschaft zu geniessen. Unter "Spielhilfe/Memberinfo" findest Du genaue Informationen dazu.</div><br><div class='text'>Es sind keine neuen Nachrichten für dich eingegangen.<br>Es gibt keine neuen Missionen.<br>Es sind keine neuen Berichte eingetroffen.<br>Es sind keine neuen Kampfberichte vorhanden.<br><br><div class='textgross'>Spielneuigkeiten:<br><br><table cellspacing='1' cellpadding='0' border='0' width='100%'><tr><td style='border-radius: 25px; border: 5px double; padding: 10px; vertical-align:top; font-weight: bold;'><div style='font-size: 20px;'>13.05.26</div></td><td style='border-radius: 25px; border: 5px double; padding: 10px; vertical-align:top; font-weight: bold;'><div class='textgross justify'>Happy Birthday VZ, alles gute zum 25!<br />
<br />
Kaum zu glauben. VZ ist nun ein viertel Jahrhundert alt.</div><br><br><table width='100%'><tr><td><div class='textsmall left'><a href='forumtopic.php?topic=2685'>5 Kommentar/e</a></div></td><td><div class='textsmall right'>posted by <b>Admin</b></div></td></tr></table></td></tr><tr><td style='border-radius: 25px; border: 5px double; padding: 10px; vertical-align:top; font-weight: bold;'><div style='font-size: 20px;'>04.11.25</div></td><td style='border-radius: 25px; border: 5px double; padding: 10px; vertical-align:top; font-weight: bold;'><div class='textgross justify'>Da Memberschaft derzeit deaktiviert ist sind nun &quot;alle&quot; Memberfunktionen für alle aktiviert.</div><br><br><table width='100%'><tr><td><div class='textsmall left'><a href='forumtopic.php?topic=2629'>0 Kommentar/e</a></div></td><td><div class='textsmall right'>posted by <b>Admin</b></div></td></tr></table></td></tr><tr><td style='border-radius: 25px; border: 5px double; padding: 10px; vertical-align:top; font-weight: bold;'><div style='font-size: 20px;'>13.05.25</div></td><td style='border-radius: 25px; border: 5px double; padding: 10px; vertical-align:top; font-weight: bold;'><div class='textgross justify'>Happy Birthday VZ, alles gute zum 24!<br />
<br />
Lang ist es her. Am 13.05.2001 ging die erste Version von der Verbrannte Zone online. Der erste Code für das Spiel wurde am 08.05.2001 geschrieben.<br />
<br />
Verbrannte Zone 2 ging am 20.11.2001 an den Start.<br />
Das Remake von Version 1 am 04.02.2006 <br />
Und Verbrannte Zone 3 am 13.04.2012</div><br><br><table width='100%'><tr><td><div class='textsmall left'><a href='forumtopic.php?topic=2570'>6 Kommentar/e</a></div></td><td><div class='textsmall right'>posted by <b>Admin</b></div></td></tr></table></td></tr><tr><td style='border-radius: 25px; border: 5px double; padding: 10px; vertical-align:top; font-weight: bold;'><div style='font-size: 20px;'>12.03.25</div></td><td style='border-radius: 25px; border: 5px double; padding: 10px; vertical-align:top; font-weight: bold;'><div class='textgross justify'>[h1]PS: Der Bug wurde behoben.[/h1]<br />
<br />
Es wurde ein BUG in der Routenverschiebung entdeckt:<br />
<br />
BEIM TRANSFER VON EINHEITEN zwischen Routen mithilfe der Routenverschiebung, kann es dazu kommen, dass Einheiten verschwinden.<br />
<br />
Bitte dieses Feature nicht verwenden, bis es repariert wurde. Dies wird vorraussichtlich am 27.03 passieren.</div><br><br><table width='100%'><tr><td><div class='textsmall left'><a href='forumtopic.php?topic=2545'>1 Kommentar/e</a></div></td><td><div class='textsmall right'>posted by <b>Admin Sral</b></div></td></tr></table></td></tr><tr><td style='border-radius: 25px; border: 5px double; padding: 10px; vertical-align:top; font-weight: bold;'><div style='font-size: 20px;'>23.02.25</div></td><td style='border-radius: 25px; border: 5px double; padding: 10px; vertical-align:top; font-weight: bold;'><div class='textgross justify'>Um die Vorzüge einer Memberschaft nutzen zu können, haben heute alle Spieler, nach Absprache mit dem Admin 2000 Credits erhalten.<br />
Unter Optionen / Credits kann für 2000 Credits 1 Jahr Memberschaft freigeschaltet werden.<br />
<br />
Das Adminteam dankt allen Spielern, dass sie trotz langer Flaute zur Verbrannten Zone zurückgekehrt sind. Natürlich hoffen wir neben<br />
weiteren Spielern auf ein angeregtes aktives spielen.</div><br><br><table width='100%'><tr><td><div class='textsmall left'><a href='forumtopic.php?topic=2538'>2 Kommentar/e</a></div></td><td><div class='textsmall right'>posted by <b>Judge</b></div></td></tr></table></td></tr></table><div class='textcenter'><a href='info.php?archiv=1' target='main'>News Archiv</a></div><script type="text/javascript">
	if (('localStorage' in window) && (window['localStorage']!= null)){
		localStorage.setItem("lsguid", "b2bf05-2b090f-6b106918");
	}
</script>
</BODY></HTML></BODY></HTML>
