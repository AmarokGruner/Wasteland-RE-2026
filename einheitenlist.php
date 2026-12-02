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
<div class='title'>bekannte Einheiten</div><script type="text/javascript">
<!--

	// kategorie Array
	var catArray = new Array("Infanterie", "Kavallerie", "Kriegsboot", "Kriegsschiff", "Handelsschiff", "Kriegsmaschine", "Handelsfahrzeug", "Handelszeppelin", "Artillerieeinheit", "U-Boot", "Zeppelin", "Zivilist", "Ruderboot", "Segelboot", "Streitwagen", "Handelsuboot", "Kampfgebäude");
	catArray.sort();
	
	var classActiv = "boxfarbe4 inboxh";
	var classInactiv = "boxfarbe9 inboxd";

	// kategorie links ausgeben
	document.write("<div style=\"text-align:center; margin: 0 auto;\">");
	document.write("<span class=\"boxfarbe4 inboxh\" style=\"display:inline-block; padding:3px; margin:1px; cursor:pointer;\" onclick=\"switchVisibility(this);\">Alle</span>");
	for (var i=0; i<catArray.length; i++)
	{
		document.write("<span class=\"boxfarbe4 inboxh\" style=\"display:inline-block; padding:3px; margin:1px; cursor:pointer;\" onclick=\"switchVisibility(this);\">" + catArray[i] + "</span>");
	}
	document.write("</div>");

	// add js function for hide and show product types
	function switchVisibility(node)
	{
		//alert(node.innerHTML)
		var productType = node.innerHTML;
		var productClass = node.className;
		var rows = document.getElementById("einheiten").getElementsByTagName("tbody")[0].getElementsByTagName("tr");
		for (var i=1; i<=rows.length-1; i++)
		{
			if (rows[i].className == productType || (productType == 'Alle' && rows[i].className!=''))
			{
				if (productClass == classActiv)
				{
					rows[i].style.display = "none";
				}
				else
				{
					rows[i].style.display = "";
				}
			}
		}
		if (productClass == classActiv)
		{
			node.className = classInactiv;
		}
		else
		{
			node.className = classActiv;
		}

		// se color for all type navi elements, if "all" is clicked 
		if (productType == 'Alle')
		{
			var typeNaviNodes = node.parentNode.getElementsByTagName("span");
			for (var i=0; i<=typeNaviNodes.length-1; i++)
			{
				if (productClass == classActiv)
				{
					typeNaviNodes[i].className = classInactiv;
				}
				else
				{
					typeNaviNodes[i].className = classActiv;
				}
			}
		}
	}

//-->
</script><br>
<table cellspacing='1' cellpadding='0' id='einheiten' align='center'><tr><td class='boxfarbe4 inboxh center'><b>Link</b></td><td class='boxfarbe4 inboxh left'><a href='einheitenlist.php?sortiert=id2'>ID</a></td><td class='boxfarbe4 inboxh left'><a href='einheitenlist.php?sortiert=name1'>Einheit</a></td><td class='boxfarbe4 inboxh left'><a href='einheitenlist.php?sortiert=klasse1'>Einheitenklasse</a></td><td class='boxfarbe4 inboxh left'><a href='einheitenlist.php?sortiert=typ1'>Fortbewegung</a></td><td class='boxfarbe4 inboxh left'><a href='einheitenlist.php?sortiert=btyp1'>Erstellbedingung</a></td><td class='boxfarbe4 inboxh left'><a href='einheitenlist.php?sortiert=mtyp1'>Zugehörig</a></td></tr><tr class='Infanterie'><td class='boxfarbe4 inboxh center'><a href='einheitenvorschau.php?id=1'>Info</a></td><td class='boxfarbe11 inboxd right'>1</td><td class='boxfarbe11 inboxd left'>Rekrut(en)</td><td class='boxfarbe11 inboxd left'>Infanterie</td><td class='boxfarbe11 inboxd left'>Boden</td><td class='boxfarbe11 inboxd left'>-</td><td class='boxfarbe11 inboxd left'>Militär</td></tr><tr class='Handelsfahrzeug'><td class='boxfarbe4 inboxh center'><a href='einheitenvorschau.php?id=2'>Info</a></td><td class='boxfarbe9 inboxd right'>2</td><td class='boxfarbe9 inboxd left'>Handelskarren</td><td class='boxfarbe9 inboxd left'>Handelsfahrzeug</td><td class='boxfarbe9 inboxd left'>Boden</td><td class='boxfarbe9 inboxd left'>-</td><td class='boxfarbe9 inboxd left'>Zivil</td></tr><tr class='Infanterie'><td class='boxfarbe4 inboxh center'><a href='einheitenvorschau.php?id=10'>Info</a></td><td class='boxfarbe11 inboxd right'>10</td><td class='boxfarbe11 inboxd left'>Speerkämpfer</td><td class='boxfarbe11 inboxd left'>Infanterie</td><td class='boxfarbe11 inboxd left'>Boden</td><td class='boxfarbe11 inboxd left'>-</td><td class='boxfarbe11 inboxd left'>Militär</td></tr><tr class='Zivilist'><td class='boxfarbe4 inboxh center'><a href='einheitenvorschau.php?id=21'>Info</a></td><td class='boxfarbe9 inboxd right'>21</td><td class='boxfarbe9 inboxd left'>Siedler</td><td class='boxfarbe9 inboxd left'>Zivilist</td><td class='boxfarbe9 inboxd left'>Boden</td><td class='boxfarbe9 inboxd left'>-</td><td class='boxfarbe9 inboxd left'>Zivil</td></tr><tr class='Handelsfahrzeug'><td class='boxfarbe4 inboxh center'><a href='einheitenvorschau.php?id=34'>Info</a></td><td class='boxfarbe11 inboxd right'>34</td><td class='boxfarbe11 inboxd left'>Handelskarren</td><td class='boxfarbe11 inboxd left'>Handelsfahrzeug</td><td class='boxfarbe11 inboxd left'>Boden</td><td class='boxfarbe11 inboxd left'>-</td><td class='boxfarbe11 inboxd left'>Zivil</td></tr><tr class='Handelsfahrzeug'><td class='boxfarbe4 inboxh center'><a href='einheitenvorschau.php?id=120'>Info</a></td><td class='boxfarbe9 inboxd right'>120</td><td class='boxfarbe9 inboxd left'>Handelskarren</td><td class='boxfarbe9 inboxd left'>Handelsfahrzeug</td><td class='boxfarbe9 inboxd left'>Boden</td><td class='boxfarbe9 inboxd left'>-</td><td class='boxfarbe9 inboxd left'>Militär</td></tr><tr class='Infanterie'><td class='boxfarbe4 inboxh center'><a href='einheitenvorschau.php?id=133'>Info</a></td><td class='boxfarbe11 inboxd right'>133</td><td class='boxfarbe11 inboxd left'>Pionier</td><td class='boxfarbe11 inboxd left'>Infanterie</td><td class='boxfarbe11 inboxd left'>Boden</td><td class='boxfarbe11 inboxd left'>-</td><td class='boxfarbe11 inboxd left'>Militär</td></tr></body></html></BODY></HTML>