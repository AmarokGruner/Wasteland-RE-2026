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
    F1 = window.open("directhelp.php?site=forumnew", "helpbox", "width=600,height=400,left=150,top=100,dependent=yes,location=no,menubar=no,resizable=yes,scrollbars=yes,status=no,toolbar=no");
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
<table cellspacing='1' cellpadding='0' align='right' style='position:absolute; z-index:1000; top:0px; right:0px;'><tr><td bgcolor='#777777'><table cellspacing='1' cellpadding='0' align='right'><tr><td bgcolor='#2c2c2c' class='inboxhright'><nobr><i><a href="javascript:openDirectHelp()">Direkthilfe</a></i></nobr></td></tr></table></td></tr></table><table cellspacing='1' cellpadding='0' width="100%" class="forumtable">
<tr>
<td colspan="5" class="textleft">&nbsp;Forum Übersicht</div></tr>
<tr>
<td class="boxfarbe4 inboxh" width="60%" colspan="2">Forum</td>
<td class="boxfarbe4 inboxh" width="10%">Themen</td>
<td class="boxfarbe4 inboxh" width="10%">Beiträge</td>
<td class="boxfarbe4 inboxh" width="20%">Letzter Beitrag</td>
</tr>
<tr>
<td class="Array" colspan="5">&nbsp;&nbsp;<a href="forumnew.php?basecat=6">VZ 3.5 Der Neubeginn 2016</a></td>
</tr>
<tr>
<td class="center boxfarbe11 inboxd" width="5%"><img border="0" src="design/off.gif" alt="offen"></td>
<td class="boxfarbe11 inboxd"><a href="forumview.php?cat=18">News</a><br>Hier kann über die News gesprochen werden.</td>
<td class="center boxfarbe11 inboxd">90</td>
<td class="center boxfarbe11 inboxd">954</td>
<td class="center boxfarbe11 inboxd"><nobr>15.05.2026 12:24<br><font color="#FF9020">Dorkas</font></nobr></td>
</tr>
<tr>
<td class="center boxfarbe9 inboxd" width="5%"><img border="0" src="design/off.gif" alt="offen"></td>
<td class="boxfarbe9 inboxd"><a href="forumview.php?cat=27">Basis</a><br>Hier werden generelle und wichtige Ereignisse diskutiert und bekannt gegeben, welche nicht in eines der anderen Foren passen.</td>
<td class="center boxfarbe9 inboxd">34</td>
<td class="center boxfarbe9 inboxd">395</td>
<td class="center boxfarbe9 inboxd"><nobr>02.07.2025 12:17<br><font color="#00BFE0">Sral93</font></nobr></td>
</tr>
<tr>
<td class="center boxfarbe11 inboxd" width="5%"><img border="0" src="design/off.gif" alt="offen"></td>
<td class="boxfarbe11 inboxd"><a href="forumview.php?cat=23">Informationen, Neuerungen und Bugfix</a><br></td>
<td class="center boxfarbe11 inboxd">46</td>
<td class="center boxfarbe11 inboxd">298</td>
<td class="center boxfarbe11 inboxd"><nobr>14.10.2026 10:00<br><font color="#ff0000">Admin</font></nobr></td>
</tr>
<tr>
<td class="center boxfarbe9 inboxd" width="5%"><img border="0" src="design/off.gif" alt="offen"></td>
<td class="boxfarbe9 inboxd"><a href="forumview.php?cat=26">Hilfe und Probleme</a><br>Hilfe und Probleme im Spiel, hier kannst Du alle Fragen stellen.</td>
<td class="center boxfarbe9 inboxd">190</td>
<td class="center boxfarbe9 inboxd">1396</td>
<td class="center boxfarbe9 inboxd"><nobr>28.11.2026 20:31<br><font color="#FFDFBF">Miphois</font></nobr></td>
</tr>
<tr>
<td class="center boxfarbe11 inboxd" width="5%"><img border="0" src="design/off.gif" alt="offen"></td>
<td class="boxfarbe11 inboxd"><a href="forumview.php?cat=25">Bug Report</a><br>Du hast einen Fehler im Spiel gefunden? Bitte hier reinschreiben.</td>
<td class="center boxfarbe11 inboxd">229</td>
<td class="center boxfarbe11 inboxd">1446</td>
<td class="center boxfarbe11 inboxd"><nobr>27.11.2026 16:03<br><font color="#EE0000">Guanchenbob</font></nobr></td>
</tr>
<tr>
<td class="center boxfarbe9 inboxd" width="5%"><img border="0" src="design/off.gif" alt="offen"></td>
<td class="boxfarbe9 inboxd"><a href="forumview.php?cat=24">Vorschläge</a><br>Hier ist Platz für Ideen und Anregungen.</td>
<td class="center boxfarbe9 inboxd">174</td>
<td class="center boxfarbe9 inboxd">1517</td>
<td class="center boxfarbe9 inboxd"><nobr>12.10.2026 23:32<br><font color="#ff003f">Oxtorner</font></nobr></td>
</tr>
<tr>
<td class="center boxfarbe11 inboxd" width="5%"><img border="0" src="design/off.gif" alt="offen"></td>
<td class="boxfarbe11 inboxd"><a href="forumview.php?cat=22">Entwicklerteam</a><br></td>
<td class="center boxfarbe11 inboxd">2</td>
<td class="center boxfarbe11 inboxd">10</td>
<td class="center boxfarbe11 inboxd"><nobr>05.03.2017 18:47<br><font color="#FFFF00">Gerz</font></nobr></td>
</tr>
<tr>
<td class="center boxfarbe9 inboxd" width="5%"><img border="0" src="design/off.gif" alt="offen"></td>
<td class="boxfarbe9 inboxd"><a href="forumview.php?cat=17">Spassforum</a><br>Alles was nicht mit VZ zu tun hat, zum blödeln oder was auch immer. (Wie Müllforum aus VZ2)</td>
<td class="center boxfarbe9 inboxd">41</td>
<td class="center boxfarbe9 inboxd">257</td>
<td class="center boxfarbe9 inboxd"><nobr>07.09.2026 12:10<br><font color="#ae81ca">Myrami</font></nobr></td>
</tr>
<tr>
<td class="Array" colspan="5">&nbsp;&nbsp;<a href="forumnew.php?basecat=8">Rebirth</a></td>
</tr>
<tr>
<td class="center boxfarbe11 inboxd" width="5%"><img border="0" src="design/off.gif" alt="offen"></td>
<td class="boxfarbe11 inboxd"><a href="forumview.php?cat=41">Politik</a><br>Hier werden alle politischen Bekanntmachungen gemacht oder Diskussionen zur Politik geführt.
Es wäre wünschenswert, Beiträge in rollenspieltechnischer Forum zu verfassen, ist aber nicht zwingend gefordert.</td>
<td class="center boxfarbe11 inboxd">5</td>
<td class="center boxfarbe11 inboxd">38</td>
<td class="center boxfarbe11 inboxd"><nobr>06.08.2026 18:43<br><font color="#FFDFBF">Miphois</font></nobr></td>
</tr>
<tr>
<td class="center boxfarbe9 inboxd" width="5%"><img border="0" src="design/off.gif" alt="offen"></td>
<td class="boxfarbe9 inboxd"><a href="forumview.php?cat=42">Handel</a><br>Du suchst einen Handelspartner oder einen Rohstoff und in der Handelsübersicht wurdes du nicht fündig?
Hier kannst du dann eine Suchanfrage starten oder vielleicht willst du etwas anbieten, auch dann bist du hier richtig.</td>
<td class="center boxfarbe9 inboxd">13</td>
<td class="center boxfarbe9 inboxd">52</td>
<td class="center boxfarbe9 inboxd"><nobr>28.11.2026 08:24<br><font color="#551165">Pactman</font></nobr></td>
</tr>
<tr>
<td class="center boxfarbe11 inboxd" width="5%"><img border="0" src="design/off.gif" alt="offen"></td>
<td class="boxfarbe11 inboxd"><a href="forumview.php?cat=45">Sport</a><br>Hierher gehören alle Bekanntmachungen oder Diskussionen zu Sportarten und deren Clubs.</td>
<td class="center boxfarbe11 inboxd">8</td>
<td class="center boxfarbe11 inboxd">70</td>
<td class="center boxfarbe11 inboxd"><nobr>23.10.2026 23:19<br><font color="#008f00">Michael</font></nobr></td>
</tr>
<tr>
<td class="Array" colspan="5">&nbsp;&nbsp;<a href="forumnew.php?basecat=2">Verbrannte Zone 3.0 (Archiv)</a></td>
</tr>
<tr>
<td class="center boxfarbe11 inboxd" width="5%"><img border="0" src="design/off.gif" alt="offen"></td>
<td class="boxfarbe11 inboxd"><a href="forumview.php?cat=10">Basis</a><br>Hier werden generelle und wichtige Ereignisse diskutiert und bekannt gegeben, welche nicht in eines der anderen Foren passen.</td>
<td class="center boxfarbe11 inboxd">67</td>
<td class="center boxfarbe11 inboxd">1042</td>
<td class="center boxfarbe11 inboxd"><nobr>21.10.2016 04:08<br><font color="#127376">Tormter</font></nobr></td>
</tr>
<tr>
<td class="center boxfarbe9 inboxd" width="5%"><img border="0" src="design/off.gif" alt="offen"></td>
<td class="boxfarbe9 inboxd"><a href="forumview.php?cat=12">Bug Report</a><br>Du hast einen Fehler im Spiel gefunden? Bitte hier reinschreiben.</td>
<td class="center boxfarbe9 inboxd">265</td>
<td class="center boxfarbe9 inboxd">1403</td>
<td class="center boxfarbe9 inboxd"><nobr>26.09.2016 22:18<br><font color="#008f00">Michael</font></nobr></td>
</tr>
<tr>
<td class="center boxfarbe11 inboxd" width="5%"><img border="0" src="design/off.gif" alt="offen"></td>
<td class="boxfarbe11 inboxd"><a href="forumview.php?cat=13">Vorschläge</a><br>Du hast eine Idee für das Spiel? Dann kannst du das hier reinschreiben.</td>
<td class="center boxfarbe11 inboxd">171</td>
<td class="center boxfarbe11 inboxd">1331</td>
<td class="center boxfarbe11 inboxd"><nobr>06.09.2017 05:48<br><font color="#8000ff">Draal Darkmyser</font></nobr></td>
</tr>
<tr>
<td class="center boxfarbe9 inboxd" width="5%"><img border="0" src="design/off.gif" alt="offen"></td>
<td class="boxfarbe9 inboxd"><a href="forumview.php?cat=11">Hilfe und Probleme</a><br>Hilfe und Probleme im Spiel, hier kannst Du alle Fragen stellen.</td>
<td class="center boxfarbe9 inboxd">231</td>
<td class="center boxfarbe9 inboxd">1539</td>
<td class="center boxfarbe9 inboxd"><nobr>15.10.2022 17:10<br><font color="#eb4afc">Recom</font></nobr></td>
</tr>
<tr>
<td class="center boxfarbe11 inboxd" width="5%"><img border="0" src="design/off.gif" alt="offen"></td>
<td class="boxfarbe11 inboxd"><a href="forumview.php?cat=19">Projekte</a><br>Planung für Zukünftige Projekte</td>
<td class="center boxfarbe11 inboxd">1</td>
<td class="center boxfarbe11 inboxd">18</td>
<td class="center boxfarbe11 inboxd"><nobr>06.09.2017 01:47<br><font color="#8000ff">Draal Darkmyser</font></nobr></td>
</tr>
<tr>
<td class="boxfarbe4 inboxh" width="60%" colspan="5"></td>
</tr>
</table>
</BODY></HTML>