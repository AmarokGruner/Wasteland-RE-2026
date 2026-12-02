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
<div class='title'>Wasser <i>(ID: 2)</i></div><form action='' ENCTYPE='multipart/form-data' METHOD='POST'><table cellspacing='1' cellpadding='0' align='center' width='60%'><tr><td class='boxfarbe4 inboxh left'>Typ</td><td class='boxfarbe9 inboxd right'>Getränk</td></tr><tr><td class='boxfarbe4 inboxh left'>Produktionswert</td><td class='boxfarbe9 inboxd right'>21</td></tr><tr><td class='boxfarbe4 inboxh left'>Platzverbrauch Landtransport</td><td class='boxfarbe9 inboxd right'>1</td></tr><tr><td class='boxfarbe4 inboxh left'>Platzverbrauch Wassertransport</td><td class='boxfarbe9 inboxd right'>1</td></tr><tr><td class='boxfarbe4 inboxh left'>Platzverbrauch Lufttransport</td><td class='boxfarbe9 inboxd right'>1</td></tr><tr><td class='boxfarbe4 inboxh left'>Verbrauch</td><td class='boxfarbe9 inboxd right'>siehe FAQ <a href='faq.php#a30'>Position 2.1.10</a></td></tr><tr><td class='boxfarbe4 inboxh left' colspan='2'><b>Folgende Gebäude verbrauchen Wasser:</b></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=27'>Ziegenfarm</a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=30'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=35'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=87'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=94'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=124'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=142'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=151'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=167'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=170'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=203'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=204'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=205'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=211'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=212'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=231'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=234'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=259'>Papiermacher</a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=288'>Ruine-Park</a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=309'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=310'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=311'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=312'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=332'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=338'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=383'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=384'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=386'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=388'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=397'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=408'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe4 inboxh left' colspan='2'><b>Folgende Gebäude produzieren Wasser:</b></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=1'>Bunker</a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=33'>Brunnen</a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=93'>Auffangbecken</a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=154'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=157'>Ruine-Pumpstation</a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=214'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=272'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=341'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=358'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=381'><span class='hinweis'>unbekanntes Gebäude</span></a></li></td></tr><tr><td class='boxfarbe9 inboxd inboxd left' colspan='2'><li><a href='gebaeudevorschau.php?id=404'>Küstenauffangbecken</a></li></td></tr><tr><td class='boxfarbe4 inboxh left' colspan='2'><b>Beschreibung: </b></td></tr><tr><td class='boxfarbe9 inboxd ' colspan='2' id='beschreibung'>Wasser ist das Hauptgetränk des Volkes, wird für diverse Zuchten und Industriezweige genutzt.<br />
Außerdem kann man mit Wasser Provinzen aufwerten bzw. vor dem Abwerten bewahren.<br />
<br />
Trotz seines geringen Preises sollte man jedoch darauf achten, seine Reserven nicht zu erschöpfen. So bald die ersten Brunnen Trocken laufen wird ein Glas Wasser oftmals für ein Vielfaches seines ursprünglichen Wertes gehandelt.<div id='beschreibungtext' style='display:none;'>Wasser ist das Hauptgetränk des Volkes, wird für diverse Zuchten und Industriezweige genutzt.<br />
Außerdem kann man mit Wasser Provinzen aufwerten bzw. vor dem Abwerten bewahren.<br />
<br />
Trotz seines geringen Preises sollte man jedoch darauf achten, seine Reserven nicht zu erschöpfen. So bald die ersten Brunnen Trocken laufen wird ein Glas Wasser oftmals für ein Vielfaches seines ursprünglichen Wertes gehandelt.</div></td></tr>		<script type="text/javascript">
		<!--
		function editbeschreibung() {
			var text = document.getElementById("beschreibungtext").innerHTML;
			text = text.replace(/<br>/g, "");
			var height = document.getElementById("beschreibung").offsetHeight;
			if(height < 20){height = 20;}
			var width = document.getElementById("beschreibung").offsetWidth;
			document.getElementById("beschreibung").innerHTML = '<textarea name=\'editbeschreibung\' class=\'formleft\' style=\'width:' + width + 'px;height:' + height + 'px;\'>' + text + '</textarea>';
			document.getElementById("aktion").innerHTML = '<input type=\'submit\' value=\'speichern\' class=\'formcenter\'>';
		}
		//-->
		</script>
		<tr><td class='boxfarbe4 inboxh left' colspan='2'><div class='textcenter'><a href='rohstoffevorschau.php?id=1'>vorheriger Rohstoff</a> / <a href='rohstoffelist.php'>Rohstoff Liste</a> / <a href='rohstoffevorschau.php?id=3'>nächster Rohstoff</a></div></td></tr></table></form></body></html></BODY></HTML>