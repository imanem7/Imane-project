-- =====================================================
-- EXERCICE : GESTION D'UN RESTAURANT
-- =====================================================
-- 1. Afficher les commandes du client 'Amina Benali'
-- 2. Quels son les plats de la commande 101 ?
-- 3. Total de la commande 101
-- 4. Le plat 'Harira' a été commandé combien de fois ?

use restaurant;

-- 1.
SELECT numCommande,dateCommande
from client
inner join commande
on client.idClient=commande.idClient
where nomClient='Amina Benali';

-- 2.
SELECT plat.*
from plat
inner join comporte
on comporte.idPlat=plat.idPlat
where numCommande=101;

-- 3.
SELECT sum(prixplatquantite) as montantTotal
from plat
inner join comporte
on comporte.idPlat=plat.idPlat
where numCommande=101;

-- 4.
select count()
from plat
inner join comporte
on plat.idPlat=comporte.idPlat
where nomPlat='Harira';

-- Quantité de plats pour chaque commande :
select Commande.numCommande,datecommande,sum(quantite) as qteTotale
from commande 
inner join comporte
on commande.numCommande=comporte.numCommande
group by commande.numCommande,datecommande;

-- Nombre de plats par client,par commande :
SELECT nomClient,commande.numCommande,count(*) as nbPlats
from client
inner join commande
on client.idClient=commande.idClient
inner JOIN comporte
on commande.numCommande=comporte.numCommande
group by nomClient,commande.numCommande