class ClientPotentiel {
  final int? id;
  final String nom;
  final String email;
  final String status;
  final String? secteur;
  final String? interetPotentiel;
  final String? source;
  final double estimationsValeur;
  final int probabiliteReussi;
  final String? notes;

  ClientPotentiel({
    this.id,
    required this.nom,
    required this.email,
    required this.status,
    this.secteur,
    this.interetPotentiel,
    this.source,
    this.estimationsValeur = 0.0,
    this.probabiliteReussi = 0,
    this.notes,
  });

  
  factory ClientPotentiel.fromJson(Map<String, dynamic> json) {
    return ClientPotentiel(
      id: json['id'],
      nom: json['nom'] ?? '',
      email: json['email'] ?? '',
      status: json['status'] ?? '',
      secteur: json['secteur'],
      interetPotentiel: json['interet_potentielle'], // Correspond au champ Laravel
      source: json['source'],
      estimationsValeur: double.tryParse(json['estimations_valeur'].toString()) ?? 0.0,
      probabiliteReussi: int.tryParse(json['probabilite_réussi'].toString()) ?? 0,
      notes: json['notes'],
    );
  }


  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'nom': nom,
      'email': email,
      'status': status,
      'secteur': secteur,
      'interet_potentielle': interetPotentiel,
      'source': source,
      'estimations_valeur': estimationsValeur,
      'probabilite_réussi': probabiliteReussi,
      'notes': notes,
    };
  }
}