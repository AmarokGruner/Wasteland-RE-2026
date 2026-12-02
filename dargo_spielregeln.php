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
<table cellspacing='1' cellpadding='0' width='100%'>
    <tr>
    <td>
    <div class='title'>Die Spielregeln</div>

    <div class='text'><div class=&apos;textgross&apos;><b>1. Regeln</b></div><br />
<b>1.1 Regeländerung</b><br />
Die Spielregeln können jederzeit von der Spielleitung abgeändert werden. Die Spieler haben die Möglichkeit inhaltliche Änderung dann zu akzeptieren oder das Spiel zu verlassen. Ein Weiterspielen ohne Zustimmung wird nicht möglich sein.<br />
<b>1.2 salvatorische Klausel</b><br />
Sollte eine der in diesen Teilnahmebedingungen aufgeführten Bestimmungen unwirksam sein, so werden die restlichen Bestimmungen davon nicht berührt. Die fehlerhafte Bestimmung ist durch eine rechtlich wirksame Bestimmung zu ersetzen.<br><br>
<div class=&apos;textgross&apos;><b>2. Anmeldung und Anmeldedaten</b></div><br />
<b>2.1 Spielernamen werden angepasst</b><br />
<br />
Leerzeichen im Spielernamen sind möglich. Die Accountnamen werden nach Eingabe automatisch verändert, so dass der erste Buchstabe jedes Wortes groß und die weiteren klein geschrieben werden.<br />
<br />
<b>2.2 Sonderzeichen</b><br />
<br />
Die Umlaute ä, ö und ü sind im Spielernamen möglich. Alle anderen Sonderzeichen sind prinzipiell im Spielernamen nicht erlaubt.<br />
<br />
<b>2.3 E-Mail Adresse erforderlich</b><br />
<br />
Sie brauchen eine gültige E-Mail Adresse um mitspielen zu können, sonst können Sie keinen Spieler erstellen. Aber Vorsicht, wenn Sie über mehr als eine E-Mail Adresse verfügen, heißt dies nicht, dass Sie mehr als 1 Account besitzen dürfen. Wir verwenden Ihre E-Mail Adresse um Sie über wichtige Spielangelegenheiten zu informieren (Newsletter) Oder Spiel interne Nachrichten oder Angriffe weiterzuleiten. Beides ist im Spiel deaktivierbar. Ihre E-Mail Adresse wird nicht an 3. weitergegeben, es sei denn ein gerichtlicher Beschluss liegt vor, der uns dazu zwingt.<br />
<br />
<b>2.4 Spielerfarbe</b><br />
<br />
Jeder Spieler kann eine eigene Spielerfarbe festlegen. Einige Spielerfarben sind im Spiel verboten, dazu gehören z.B. Schwarz, Weiß und alle anderen Farben, die schlecht lesbar sind. Den Admins steht es zu, eine Spielerfarbe zu ändern sollte diese nicht gut lesbar sein.<br />
<br><br>
<div class=&apos;textgross&apos;><b>3. Spielregeln</b></div><br />
<b>3.1 Pro Person ist nur ein Spieler erlaubt</b><br />
<br />
Wenn mehrere Personen den selben Anschluss verwenden, ist die vorherige Erlaubnis eines Admins ein Muss. Dieser entscheidet in dem Falle, ob es erlaubt wird.<br />
<br />
Wird trotzdem mehr als ein Spieler ohne Erlaubnis erstellt, werden die Accounts automatisch von einem Suchprogramm, welches die Spieler vergleicht, gesperrt! Außerdem müssen die Spieler, welche den selben Anschluss verwenden mit besonderer Überwachung rechnen. Keiner der Spieler darf vom anderen profitieren, sonst ist es Dummieplay.<br />
<br />
<b>3.2 Wenn ein Account offensichtlich von einem anderen Account profitiert so ist das auch Dummieplay</b><br />
<br />
Sei es ein absichtliches Verlieren eines Kampfes oder ein Verkauf von Rohstoffen zu unfairen Bedingungen. Hier ist besonders auch das Auge der Mitspieler gefragt. Wir bevorzugen eine faire Spielweise und Spieler, die sich nicht daran halten werden natürlich bestraft oder gesperrt! Jeder Spieler weiß ganz genau, was fair und was unfair ist. Im Zweifelsfall lieber einen der Admins fragen. Die Admins entscheiden dann auch, ob eine Aktion nicht legal ist oder war. Auch im Erstfall kann eine Aktion als nicht legal eingestuft und die Spieler entsprechend bestraft werden.<br />
<br />
<b>3.3 Es ist nicht erlaubt, sich für andere Spieler einzuloggen</b><br />
<br />
Geschieht dies trotzdem, wird das Suchprogramm den betroffen Account sofort sperren. Urlaubsvertretungen sind möglich, dafür brauchen Sie jedoch die vorherige Erlaubnis und Freischaltung eines Admins.<br />
<br />
<b>3.4 Spielfunktionen erfüllen nur ihren Zweck</b><br />
<br />
Das heißt, die Funktion Angreifen ist z.B. nur dafür gedacht, Kriege zu führen und nicht um Provinzen an andere Spieler zu übergeben oder zu verkaufen. Jede andere Verwendung einer Spielfunktion ist ohne Zustimmung eines Admins verboten.<br />
<br />
<b>3.5 Keine Übergabe vor Reset</b><br />
<br />
Wenn ein Spieler sich dazu entschließt das Spiel zu verlassen oder zu resetten, darf dieser absolut gar nichts an andere Spieler übergeben. Spieler, welche trotzdem etwas erhalten haben, ohne vorher ihre Zustimmung gegeben zu haben, sind dazu verpflichtet, dies sofort einem Admin mitzuteilen. Das Verwenden dieser erhaltenen Spieldaten ist verboten und wird streng bestraft.<br />
<br />
<b>3.6 Ausnützen von Programmfehler</b><br />
<br />
Das Ausnützen von Bug&apos;s im Spiel hat eine Bestrafung des Spielers zur Folge. Wenn Sie einen Fehler finden, so ist dieser sofort einem Admin mitzuteilen. In der Regel werden Spieler, die einen gröberen Fehler melden belohnt. Das Erpressen der Admins mit gefunden Fehlern hat eine sofortige Löschung des Spielers zur Folge!<br />
<br><br>
<div class=&apos;textgross&apos;><b>4. Login und Spielstrafen</b></div><br />
<b>4.1 Spiellogdaten und andere Spieldaten</b><br />
<br />
Das Spiel schreibt automatisch über Logfiles Daten wie z.B. Name des Spielers und Spielaktionen mit, um eine faire Spielweise zu garantieren.<br />
<br />
<b>4.2 Richtigkeit</b><br />
<br />
Die Spielleitung übernimmt die Garantie, dass diese Logfiles nicht manipuliert werden. Dazu sind diese über das Spielinterface nur lesbar jedoch nicht bearbeitbar. <br />
<br />
<b>4.3 Beweiskraft</b><br />
<br />
Diese Logfiles gelten im Spiel als Beweise. Entscheidungen, die anhand der Logfiles vom Adminteam getroffen werden, sind nicht anfechtbar.<br />
<br />
<b>4.4 Strafmass</b><br />
<br />
Wenn ein Spieler gegen die Regeln verstößt, legen die Admins, je nach Schwere des Vergehens, das Strafmass fest, die Höchststrafe ist Löschung des Spielers. Die Entscheidungen der Admins über das Strafmass sind zu akzeptieren. Wiederholungstäter müssen auch mit höheren Strafen rechnen.<br />
<br />
<b>4.5 Memberregelung</b><br />
<br />
Member, die eines Regelverstoßes überführt wurden und vom Spiel ausgeschlossen wurden, haben kein Anrecht auf die von ihnen noch nicht bezogene Memberzeit.<br />
<br />
<b>4.6 Nicht wissen schützt vor Strafe nicht</b><br />
<br />
Nicht wissen schützt auch hier vor Strafe nicht. Es ist Pflicht der Spieler sich über die Regeln zu informieren. Jede Änderung wird bekannt gegeben und wird als gelesen angesehen, wenn sie der Spieler akzeptiert.<br />
<br />
<b>4.7 Pranger</b><br />
<br />
Die Spielleitung hält sich das Recht vor, Spielerverstöße und den Regelverstoß der überführten Spieler sowie ihr Accountnamen an den Pranger zu stellen.<br />
<br />
<b>4.8 Fairnessgarantie</b><br />
<br />
Die Spielleitung ist stets bemüht, alle Spieler gleich zu behandeln. Spieler, die sich irgendwelche Privilegien erhoffen, weil sie Mithelfer oder Member sind, sind hier fehl am Platz.<br />
<br />
<b>4.9 Drohungen und Erpressungen</b><br />
<br />
Einige Spieler drohen, wenn sie bestraft werden sollen, damit, das Spiel zu verlassen oder dem Spiel schaden zu wollen. Wer mit seiner Bestrafung nicht einverstanden ist, hat das Recht jederzeit das Spiel zu verlassen. Das Adminteam hält sich das Recht vor, diese Spieler sofort aus dem Spiel auszuschließen bevor diese schaden bei Mitspielern anrichten können.<br />
<br><br>
<div class=&apos;textgross&apos;><b>5. Spielaccount</b></div><br />
<b>5.1 Credits</b><i>Wird nicht mehr angewandt</i><br />
Credits sind die Spiel interne Währung mit der man spezielle Leistungen wie z.B. Memberzeit erwerben kann.<br />
<br />
Credits kann man mittels Geldeinzahlung in EUR oder CHF erwerben. Auch werden Belohnungen für Spieler und freiwillige Helfer in Form von Credits ausgeschüttet.<br />
<br />
Credits sind kein echtes Geld und es ist daher nicht möglich Credits durch die Spielleitung in reales Geld umzuwandeln. <br />
<br />
Es ist erlaubt Credits spielintern an andere Spieler zu verschenken.<br />
<br />
<b>5.2 Memberaccount</b><i>Wird nicht mehr angewandt</i><br />
<br />
Member erwerben im Spiel zusätzliche Leistungen, welche sie mit zusätzlichen Spielfunktionen und einer werbefreien Spielumgebung ausstattet.<br />
<br />
<b>5.3 Memberzeit</b><i>Wird nicht mehr angewandt</i><br />
<br />
Memberzeit ist nicht an Dritte übertragbar. Nicht bezogene Leistungen sind nicht rückforderbar und nicht in Credits umwandelbar.<br />
<br />
<b>5.4 Unspielbarkeitsklausel</b><br />
<br />
Sollte über den Zeitraum von mehr als 1 Tag der Server oder das Spiel für alle nicht erreichbar sein, so haben aktuelle Member das Recht diese Zeit gutgeschrieben zu bekommen.<br />
<br />
Sollte durch ein Spiel oder Serverproblem ein Memberaccount eines Spielers ganz oder teilweise unspielbar oder blockiert sein, so hat dieser das Recht die verlorene Zeit gutgeschrieben zu bekommen, sofern sein Problem nicht innerhalb von 24 Stunden gelöst wurde, nach Bekanntgabe des Problems an den Administrator.<br />
<br />
Davon ausgeschlossen sind Browser spezifische Probleme die nur am verwendeten Webbrowser des User auftreten. Es ist daher zumutbar, dass der Spieler im Zeitraum in dem das Problem auftritt, auf einen funktionierenden Browser umsteigt.<br />
<br />
<b>5.5 Offenlegung der Accountdaten</b><br />
<br />
Die Teilnehmer erklären sich einverstanden, dass ihre Spielerdaten sowie ihr Pseudonym zu Zwecken des Rankings auf der Internetseite der Spielbetreiber oder auf der verwendeten Spieleplattform bg4m.com veröffentlicht werden.<br />
<br />
Davon ausgenommen sind E-Mail Adressen, IP Adresse und Passwörter der User.<br />
<br />
<b>5.6 Accounteigentum</b><br />
<br />
Jeder Account ist Eigentum der Spielbetreiber. Diese Accounts werden kostenlos bereitgestellt und sind nicht kaufbar oder verkaufbar. Member kaufen nicht den Account, sondern die zusätzlichen Leistungen. Der Rechtsweg ist in jedem Fall ausgeschlossen.<br />
<br />
<b>5.7 Teilnahme</b><br />
<br />
Die Spieler haben kein Teilnahmerecht da dieses Spiel kostenlos ist. Dies bedeutet das gelöschte Spieler kein Recht auf Spielerersatz sowie auch sonst keine Ansprüche geltend machen können.<br />
<br />
Das Teilnahmerecht kann jedem Spieler zu jedem Zeitpunkt entzogen werden.<br />
<br />
Bei Regelverstößen besteht kein Anspruch auf die nicht bezogene Memberzeit oder noch verfügbaren Credits.<br />
<br><br>
<div class='textgross'><b>6. Das Spiel</b></div>
<b>6.1 Veränderung und Weiterentwicklung</b><br>
Die Spielbetreiber haben das Recht, jederzeit nach eigenem Ermessen Teile des Spiels zu verändern, entfernen oder zu erweitern. Für entstandene Schäden oder Nachteile können keine Ansprüche geltend gemacht werden.<br>
<b>6.2 Support</b><br>
Der Administrator ist nicht verpflichtet, Support zu leisten. Der Support ist eine reine Serviceleistung. Auf eine sofortige Bearbeitung besteht kein Recht.<br>
<b>6.3 Datenverlust</b><br>
Es kann immer wieder vorkommen, dass durch höhere Gewalt oder Versagen der Server Hard- oder Software der aktuelle Spielstand verloren gehen kann. Dies kann dazu führen, dass ein Spielstandbackup wieder aufgespielt oder im schlimmsten Fall das Spiel neu gestartet werden muss.<br>
<b>6.4 Spielende</b><br>
Der Administrator kann jederzeit diese Dienstleistung einstellen. Member besitzen dann das Recht ihre nicht bezogene Memberzeit bei der Spielleitung als Geldersatz einzufordern.<br><br><br>
<div class='textgross'><b>7. Rechtliches</b></div>
<b>7.1 Spielertexte und -grafiken</b><br>
Rechtsradikale, sexistische, politische oder andere rechtswidrige Textinhalte, Spielernamen, Provinznamen oder Grafiken sind im Spiel nicht erwünscht und werden samt Spieler des Verfassers sofort gelöscht.<br>
Wir behalten uns das Recht vor, gerichtlich gegen Übeltäter vorzugehen.<br>
<b>7.2 Spam</b><br>
Das massenhafte Schreiben von unsinnigen Beiträgen sowie Werbung für Dritte sind in den Foren und den Nachrichten nicht erlaubt und können mit einem dauerhaften Ausschluss aus dem Spiel sowie in Extremfällen mit einer Strafanzeige geahndet werden. Sollte dieser Spam den Server derart belasten, dass das Spielen für andere Benutzer unmöglich wird, können von Seiten des Administrators rechtliche Schritte gegen den betreffenden User eingeleitet werden.<br>
<b>7.3 Projektsabotage</b><br>
Sollte der Versuch unternommen werden, den Server lahm zu legen oder Serverdaten zu manipulieren, sieht der Administrator dies als Sachbeschädigung des Projekts an und wird rechtliche Schritte gegen die betreffende Person einleiten.<br>
<b>7.4 Haftungsausschluss Inhalte</b><br>
Jede Person übernimmt alleine die volle Haftung ihrer Texte und Inhalte, die im Spiel entstehen oder entstanden sind und gegen geltendes Recht verstoßen. Jegliche Haftung der Spielbetreiber für rechtliche Verstöße von Spielern, Moderatoren sowie freiwilligen Mitarbeiter ist ausgeschlossen.<br>
<b>7.5 Haftungsausschluss Schäden</b><br>
Jegliche Haftung der Spielbetreiber sowie der technischen Abwickler ist ausgeschlossen. Insbesondere wird auch die Haftung für etwaige Schäden durch Verwendung der Webseite ausgeschlossen. Unberührt bleibt die Haftung für Vorsatz und grobes Verschulden.<br><br><br>
</div>
    </td>
    </tr>
    </table>
    </div>
    </body></html></BODY></HTML>