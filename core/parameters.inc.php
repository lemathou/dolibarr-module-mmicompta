<?php

// Parametres du module. Source unique pour le setup et l'activation.
$arrayofparameters = array(
	'FACTURE_DEPOSITS_ARE_JUST_PAYMENTS'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>0),
	'MMI_INVOICE_DEPOSIT_USE_TVA_TX'=>array('type'=>'float', 'enabled'=>1),
	'MMI_COMPTA_EXPORT_LABEL_AS_ACCOUNT'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>0),
	'MMI_COMPTA_EXPORT_LIBALPHA_USE_1STLETTER'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>0),
	'INVOICE_VALIDATED_PERMIT_DEPOSIT'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>0),
);
