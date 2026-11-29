<?php

class IdeeView 
{
  public function afficher(){
    echo '<!DOCTYPE html>
    <html lang="fr">
      <head>
        <meta charset="utf-8">
        <title>IdeePT</title>
        <link rel="stylesheet" href="../CSS/header.css" />
        <link rel="stylesheet" href="../CSS/body.css" />
        <link rel="stylesheet" href="../CSS/recherche.css" />
      </head>
      <body>
        <header>
          <table>
            <tr>
              <td>
                <a href="index.php?module=Accueil" ><img src="../ressource/img/gptlogo.png" alt="logo" height="50" class="logo" ></a>
              </td>
              <td>
                <a href="index.php?module=Accueil" >Accueil</a>
              </td>
              <td>
                <a href="index.php?module=idee" >Trouver Une Idée</a>
              </td>
              <td>
                <a href="favorie.php">Mes Favories</a>
              </td>
              <td>
                <a href="mesPropositions.php">Mes Propositions</a>
              </td>
              <td>
                <a href="login.php">Se connecter/profile[actuel login]</a>
              </td>
              <td>
                <a href="profil.php">Se connecter/profile</a>
              </td>
            </tr>
          </table>
        </header>
        

        <div class="formulaireDiv">

          
          <form action="index.php?module=idee" method="post">

              <label for="theme">Choisir un thème :</label>

              <select id="theme" name="theme" required>
                  <option value="" disabled selected>-- Sélectionner un thème --</option>
                  <option value="theme1">Theme 1</option>
                  <option value="theme2">Theme 2</option>
                  <option value="theme3">Theme 3</option>
                  <option value="theme4">Theme 4</option>
              </select>

              <p>Choisir les critères :</p>

              <div>
                  <input type="checkbox" id="critere1" name="criteres" value="critere1">
                  <label for="critere1">Critère 1</label>
              </div>

              <div>
                  <input type="checkbox" id="critere2" name="criteres" value="critere2">
                  <label for="critere2">Critère 2</label>
              </div>

              <div>
                  <input type="checkbox" id="critere3" name="criteres" value="critere3">
                  <label for="critere3">Critère 3</label>
              </div>

              <div>
                  <input type="checkbox" id="critere4" name="criteres" value="critere4">
                  <label for="critere4">Critère 4</label>
              </div>

              <button type="submit">Valider le thème</button>

          </form>


        </div>



        
        <table>
          <tr>
            <td>
              
            </td>
            <td>
              <img class="buttonReaction" src="../ressource/img/favori.png" alt="mettre en favorie">   <!--jai généré les image avec claud faudra les changé surtous que je pense ça risque d être compiqué à cliquer dessus-->
            </td>
            <td>
              
            </td>
          </tr>
          <tr>
            <td>
              <table>
                <tr>
                  <td>
                    <img class="buttonReaction" src="../ressource/img/dislike.png" alt="dislike">
                  </td>
                </tr>
                <tr>
                  <td>
                    <img class="buttonReaction" src="../ressource/img/signaler.png" alt="dislike">
                  </td>
                </tr>
              </table>      
              
            </td>
            <td>
              <article class="idee">
                <h1>Ceci est une proposition </h1>
                <h3>Ceci est un placeHolder de description pour tester la taille max que peut atteindre le champ de texte, et si cela rend bien, voici si joint le début de la page wikipedia des Ornithorynque :  <br>L ornithorynque (Ornithorhynchus anatinus) est un animal semi-aquatique endémique de l est de l Australie et de la Tasmanie. C est l une des cinq espèces de l ordre des monotrèmes, seul ordre de mammifères qui pond des œufs au lieu de donner naissance à des petits complètement formés (les quatre autres espèces sont des échidnés). C est la seule espèce actuelle de la famille des Ornithorhynchidae et du genre Ornithorhynchus bien qu un grand nombre de fragments d espèces fossiles de cette famille et de ce genre aient été découverts.

    L apparence fantasmagorique de ce mammifère pondant des œufs, à la mâchoire cornée ressemblant au bec d un canard, à queue évoquant un castor, qui lui sert à la fois de gouvernail dans l eau et de réserve de graisse, et à pattes de loutre a fortement surpris les explorateurs qui l ont découvert ; bon nombre de naturalistes européens ont cru à une plaisanterie. C est l un des rares mammifères venimeux : le mâle porte sur les pattes postérieures un aiguillon qui peut libérer du venin capable de paralyser une jambe humaine ou même de tuer un chien. Les traits originaux de l ornithorynque en font un sujet d études important pour mieux comprendre l évolution des espèces animales et en ont fait un des symboles de l Australie : il a été utilisé comme mascotte pour de nombreux évènements nationaux et il figure au verso de la pièce de monnaie de vingt cents australiens.

    Jusqu au début du XXe siècle, il a été chassé pour sa fourrure mais il est à l heure actuelle protégé. Bien que les programmes de reproduction en captivité aient eu un succès très limité et qu il soit sensible aux effets de la pollution, l espèce n était pas considérée comme en danger jusque récemment ; depuis 2019, elle est décrite comme « quasi-menacée », et un rapport de l Australian Conservation Foundation (ACF) (en) de novembre 2020 a recommandé de la classer parmi les espèces menacées en vertu du code EPBC. </h3>
              </article>
            </td>
            <td>
              <img class="buttonReaction" src="../ressource/img/like.png" alt="like">
            </td>
          </tr>
        </table>
        
        
        
      </body>
    </html>';
  }
}