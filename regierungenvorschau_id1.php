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
<script type="text/javascript">
    function openform(URI1,F1) {
      F1 = window.open(URI1,F1);
    }
</script>
<TITLE>Verbrannte Zone 3 - Body</TITLE>
</HEAD>
<BODY lang='' class='  ' onLoad="openform('top.php','upper')"><script type="text/javascript">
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
<div class='title'>Stamm <i>(ID: 1)</i></div><form action='' ENCTYPE='multipart/form-data' METHOD='POST'><table cellspacing='1' cellpadding='0' align='center' width='60%'><tr><td class='boxfarbe4 inboxh left'>Formtyp</td><td class='boxfarbe9 inboxd right'>feste Regierungsform</td></tr><tr><td class='boxfarbe4 inboxh left'>Verfügbar ab Techlevel</td><td class='boxfarbe9 inboxd right'>0</td></tr><tr><td class='boxfarbe4 inboxh left'>erf. Ausbauwert des Regierungssitzes</td><td class='boxfarbe9 inboxd right'>0</td></tr><tr><td class='boxfarbe4 inboxh left'>Kulturverbreitung</td><td class='boxfarbe9 inboxd right'>normal</td><td>(100%)</td></tr><tr><td class='boxfarbe4 inboxh left'>Grundmoral</td><td class='boxfarbe9 inboxd right'>normal</td><td>(50 Moralmittelwert)</td></tr><tr><td class='boxfarbe4 inboxh left'>Forschungsfortschritt</td><td class='boxfarbe9 inboxd right'>normal</td><td>(100%)</td></tr><tr><td class='boxfarbe4 inboxh left'>Produktivität</td><td class='boxfarbe9 inboxd right'>normal</td><td>(100%)</td></tr><tr><td class='boxfarbe4 inboxh left'>Wachstum</td><td class='boxfarbe9 inboxd right'>gut</td><td>(110%)</td></tr><tr><td class='boxfarbe4 inboxh left'>Finanzen</td><td class='boxfarbe9 inboxd right'>normal</td><td>(100%)</td></tr><tr><td class='boxfarbe4 inboxh left'>Innere Sicherheit</td><td class='boxfarbe9 inboxd right'>gut</td><td>(117%)</td></tr><tr><td class='boxfarbe4 inboxh left'>Moralmalus Armee ausserhalb</td><td class='boxfarbe9 inboxd right'>maximal</td><td>(10 Moral)</td></tr><tr><td class='boxfarbe4 inboxh left'>Entfernungsmalus</td><td class='boxfarbe9 inboxd right'>maximal</td><td>(125%)</td></tr><tr><td class='boxfarbe4 inboxh left'>Anzahl benötigter Lebensmittel</td><td class='boxfarbe9 inboxd right'>minimal</td><td>(67%)</td></tr><tr><td class='boxfarbe4 inboxh left'>Anzahl benötigter Verbrauchsgüter</td><td class='boxfarbe9 inboxd right'>minimal</td><td>(67%)</td></tr><tr><td class='boxfarbe4 inboxh left'>Streikbereitschaft</td><td class='boxfarbe9 inboxd right'>keine</td><td>(0%)</td></tr><tr><td class='boxfarbe4 inboxh left'>Auswanderbereitschaft</td><td class='boxfarbe9 inboxd right'>hoch</td><td>(100%)</td></tr><tr><td class='boxfarbe4 inboxh left'>Milizen (freiwillige Provinzverteidiger)</td><td class='boxfarbe9 inboxd right'>maximal</td><td>(50%)</td></tr><tr><td class='boxfarbe4 inboxh left'>An Fremdkultur verlieren</td><td class='boxfarbe9 inboxd right'>nein</td></tr><tr><td class='boxfarbe4 inboxh left'>Aufstand</td><td class='boxfarbe9 inboxd right'>nein</td></tr><tr><td class='boxfarbe4 inboxh left'>Kann Kriege beginnen</td><td class='boxfarbe9 inboxd right'>nein</td></tr><tr><td class='boxfarbe4 inboxh left'>Anzahl Provinzen bis Malus</td><td class='boxfarbe9 inboxd right'>2</td></tr><tr><td class='boxfarbe4 inboxh left' colspan='2'><b>Malusart beim überschreiten der Provinzanzahl bei allen Provinzen:</b></td></tr><tr><td class='boxfarbe9 inboxd right' colspan='2'>16 Moral weniger</td></tr><tr><td class='boxfarbe4 inboxh left' colspan='2'><b>Beschreibung: </b></td></tr><tr><td class='boxfarbe9 inboxd ' colspan='2' id='beschreibung'> Zum ersten mal die <b>Bunker</b> nach der großen Katastrophe verlassen, schließen sich die Überlebenden Menschen in kleinen Stämmen zusammen, um die Welt aufs Neue zu erkunden.<br />
In einem Stamm herrschen feste Hierarchien und enge familiäre Bindungen. Man lebt dicht beisammen und obliegt einer militärisch vergleichbaren Befugnis- und Befehlskette.<br />
Als Vorteile dieser Regierungsform stechen konstantes Wachstum und Gewährleistung der inneren Sicherheit hervor.<br />
Nachteilig hingegen ist die Tatsache, dass ein Stamm eher klein gehalten werden muss, um weiterhin den Überblick zu behalten und nicht die Kontrolle zu verlieren.<br />
<br />
Nicht alle Menschen sind mit dieser Art von Gebundenheit zufrieden, was zu einer gefährlichen Auswanderbereitschaft führen kann. So sollte diese Art von Regierung doch lediglich dem Neuaufbau einer Zivilisation dienen.<div id='beschreibungtext' style='display:none;'> Zum ersten mal die [b]Bunker[/b] nach der großen Katastrophe verlassen, schließen sich die Überlebenden Menschen in kleinen Stämmen zusammen, um die Welt aufs Neue zu erkunden.<br />
In einem Stamm herrschen feste Hierarchien und enge familiäre Bindungen. Man lebt dicht beisammen und obliegt einer militärisch vergleichbaren Befugnis- und Befehlskette.<br />
Als Vorteile dieser Regierungsform stechen konstantes Wachstum und Gewährleistung der inneren Sicherheit hervor.<br />
Nachteilig hingegen ist die Tatsache, dass ein Stamm eher klein gehalten werden muss, um weiterhin den Überblick zu behalten und nicht die Kontrolle zu verlieren.<br />
<br />
Nicht alle Menschen sind mit dieser Art von Gebundenheit zufrieden, was zu einer gefährlichen Auswanderbereitschaft führen kann. So sollte diese Art von Regierung doch lediglich dem Neuaufbau einer Zivilisation dienen.</div></td></tr>		<script type="text/javascript">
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
		<tr><td class='boxfarbe4 inboxh left' colspan='2'><div class='textcenter'><a href='regierungenvorschau.php?id=17'>vorherige Regierung</a> / <a href='regierungenlist.php'>Regierungen Liste</a> / <a href='regierungenvorschau.php?id=2'>nächstes Regierung</a></div></td></tr></table></form></body></html></BODY></HTML>
