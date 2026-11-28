<?php
/**
* @param int $total Le nombre total de pages
* @param int $current Le numéro de la page courante
* @param int $adj (facultatif) Le nombre de pages affichées de chaque côté de la page courante (défaut : 3)
*/
function paginate($total, $current, $adj=3) {
	
	$prev = $current - 1;
	$next = $current + 1;
	$prelast = $total - 1;
	$pagination = '';

	if ($total > 1) {
		$pagination .= "<div class='text-center'><ul class='pagination'>";

		// Affichage du bouton [précédent]
		if ($current == 1)
			$pagination .= "<li class='disabled'><a><span aria-hidden='true'>&laquo;</span></a></li>";
		else
			$pagination .= "<li><a href='#panel-intro' onclick='loadGames(".$prev.")'><span aria-hidden='true'>&laquo;</span></a></li>";

		/**
		 * Début affichage des pages, l'exemple reprend le cas de 3 numéros de pages adjacents (par défaut) de chaque côté du numéro courant
		 * - CAS 1 : il y a au plus 12 pages, insuffisant pour faire une troncature
		 * - CAS 2 : il y a au moins 13 pages, on effectue la troncature pour afficher 11 numéros de pages au total
		 */

		/* ===============================================
		 *  CAS 1 : au plus 12 pages -> pas de troncature
		 * =============================================== */
		if ($total < 7 + ($adj * 2)) {
			for ($i=1; $i<=$total; $i++) {
				if ($i == $current)
					$pagination .= "<li class='active'><a>".$i."</a></li>";
				else if($i == $total)
					$pagination .= "<li class='lastpage'><a href='#panel-intro' onclick='loadGames(".$i.")'>".$i."</a></li>";
				else
					$pagination .= "<li><a href='#panel-intro' onclick='loadGames(".$i.")'>".$i."</a></li>";
			}
		}
		/* =========================================
		 *  CAS 2 : au moins 13 pages -> troncature
		 * ========================================= */
		else {
			// 1 2 3 4 5 6 7 8 9 … 16 17
			if ($current < 2 + ($adj * 2)) {
				for ($i = 1; $i < 4 + ($adj * 2); $i++) {
					if ($i == $current)
						$pagination .= "<li class='active'><a>".$i."</a></li>";
					else
						$pagination .= "<li><a href='#panel-intro' onclick='loadGames(".$i.")'>".$i."</a></li>";
				}
				// ... pour marquer la troncature
				$pagination .= "<li><a>&hellip;</a></li>";
				// et enfin les deux derniers numéros
				$pagination .= "<li><a href='#panel-intro' onclick='loadGames(".$prelast.")'>".$prelast."</a></li>";
				$pagination .= "<li class='lastpage'><a href='#panel-intro' onclick='loadGames(".$total.")'>".$total."</a></li>";
			}

			// 1 2 … 5 6 7 8 9 10 11 … 16 17
			elseif ( (($adj * 2) + 1 < $current) && ($current < $total - ($adj * 2)) ) {
				// Affichage des numéros 1 et 2
				$pagination .= "<li><a href='#panel-intro' onclick='loadGames(1)'>1</a></li>";
				$pagination .= "<li><a href='#panel-intro' onclick='loadGames(2)'>2</a></li>";
				$pagination .= "<li><a>&hellip;</a></li>";

				// les pages du milieu : les trois précédant la page courante, la page courante, puis les trois lui succédant
				for ($i = $current - $adj; $i <= $current + $adj; $i++) {
					if ($i == $current)
						$pagination .= "<li class='active'><a>".$i."</a></li>";
					else
						$pagination .= "<li><a href='#panel-intro' onclick='loadGames(".$i.")'>".$i."</a></li>";
				}

				$pagination .= "<li><a>&hellip;</a></li>";
				$pagination .= "<li><a href='#panel-intro' onclick='loadGames(".$prelast.")'>".$prelast."</a></li>";
				$pagination .= "<li class='lastpage'><a href='#panel-intro' onclick='loadGames(".$total.")'>".$total."</a></li>";
			}
			
			// 1 2 … 9 10 11 12 13 14 15 16 17
			else {
				// Affichage des numéros 1 et 2
				$pagination .= "<li><a href='#panel-intro' onclick='loadGames(1)'>1</a></li>";
				$pagination .= "<li><a href='#panel-intro' onclick='loadGames(2)'>2</a></li>";
				$pagination .= "<li><a>&hellip;</a></li>";

				// puis des neuf derniers numéros
				for ($i = $total - (2 + ($adj * 2)); $i <= $total; $i++) {
					if ($i == $current)
						$pagination .= "<li class='active'><a>".$i."</a></li>";
					else if($i == $total)
						$pagination .= "<li class='lastpage'><a href='#panel-intro' onclick='loadGames(".$i.")'>".$i."</a></li>";
					else
						$pagination .= "<li><a href='#panel-intro' onclick='loadGames(".$i.")'>".$i."</a></li>";
				}
			}
		}

		// Affichage du bouton [suivant]
		if ($current == $total)
			$pagination .= "<li class='disabled'><a><span aria-hidden='true'>&raquo;</span></a></li>";
		else
			$pagination .= "<li><a href='#panel-intro' onclick='loadGames(".$next.")'><span aria-hidden='true'>&raquo;</span></a></li>";

		$pagination .= "</ul></div>";
	}

	return $pagination;
}
?>