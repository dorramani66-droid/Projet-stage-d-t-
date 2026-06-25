import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../models/client.dart';
import '../providers/client_provider.dart';

class ClientFormScreen extends StatefulWidget {
  const ClientFormScreen({super.key});

  @override
  State<ClientFormScreen> createState() => _ClientFormScreenState();
}

class _ClientFormScreenState extends State<ClientFormScreen> {
  final _formKey = GlobalKey<FormState>();
  
  // Contrôleurs pour récupérer le texte des champs
  final _nomController = TextEditingController();
  final _emailController = TextEditingController();
  final _secteurController = TextEditingController();
  final _interetController = TextEditingController();
  final _sourceController = TextEditingController();
  final _valeurController = TextEditingController();
  final _probabiliteController = TextEditingController();
  final _notesController = TextEditingController();

  String _currentStatus = 'Nouveau'; // Valeur par défaut pour le Statut
  final List<String> _statusOptions = ['Nouveau', 'En cours', 'Converti', 'Annulé'];

  @override
  void dispose() {
    // Libérer la mémoire des contrôleurs
    _nomController.dispose();
    _emailController.dispose();
    _secteurController.dispose();
    _interetController.dispose();
    _sourceController.dispose();
    _valeurController.dispose();
    _probabiliteController.dispose();
    _notesController.dispose();
    super.dispose();
  }

  void _sauvegarderClient() async {
    if (_formKey.currentState!.validate()) {
      // Création de l'objet client avec les saisies
      final nouveauClient = ClientPotentiel(
        nom: _nomController.text,
        email: _emailController.text,
        status: _currentStatus,
        secteur: _secteurController.text.isEmpty ? null : _secteurController.text,
        interetPotentiel: _interetController.text.isEmpty ? null : _interetController.text,
        source: _sourceController.text.isEmpty ? null : _sourceController.text,
        estimationsValeur: double.tryParse(_valeurController.text) ?? 0.0,
        probabiliteReussi: int.tryParse(_probabiliteController.text) ?? 0,
        notes: _notesController.text.isEmpty ? null : _notesController.text,
      );

      final provider = Provider.of<ClientProvider>(context, listen: false);
      
      // Envoi à l'API Laravel
      bool success = await provider.addClient(nouveauClient);

      if (success) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Client ajouté avec succès dans XAMPP !'), backgroundColor: Colors.green),
        );
        Navigator.of(context).pop(); // Revenir à la liste
      } else {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text("Erreur lors de l'ajout au serveur"), backgroundColor: Colors.red),
        );
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Ajouter un Client', style: TextStyle(color: Colors.white, fontWeight: FontWeight.bold)),
        backgroundColor: const Color(0xFF1E293B),
        iconTheme: const IconThemeData(color: Colors.white),
      ),
      body: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Form(
          key: _formKey,
          child: ListView(
            children: [
              // Nom
              TextFormField(
                controller: _nomController,
                decoration: const InputDecoration(labelText: 'Nom complet *', border: OutlineInputBorder()),
                validator: (value) => value!.isEmpty ? 'Veuillez entrer un nom' : null,
              ),
              const SizedBox(height: 12),

              // Email
              TextFormField(
                controller: _emailController,
                decoration: const InputDecoration(labelText: 'E-mail *', border: OutlineInputBorder()),
                keyboardType: TextInputType.emailAddress,
                validator: (value) => value!.isEmpty ? 'Veuillez entrer un e-mail' : null,
              ),
              const SizedBox(height: 12),

              // Statut (Menu Déroulant)
              DropdownButtonFormField<String>(
                value: _currentStatus,
                decoration: const InputDecoration(labelText: 'Status *', border: OutlineInputBorder()),
                items: _statusOptions.map((status) {
                  return DropdownMenuItem(value: status, child: Text(status));
                }).toList(),
                onChanged: (value) => setState(() => _currentStatus = value!),
              ),
              const SizedBox(height: 12),

              // Secteur d'activité
              TextFormField(
                controller: _secteurController,
                decoration: const InputDecoration(labelText: 'Secteur d\'activité', border: OutlineInputBorder()),
              ),
              const SizedBox(height: 12),

              // Source
              TextFormField(
                controller: _sourceController,
                decoration: const InputDecoration(labelText: 'Source (ex: WhatsApp, Site web)', border: OutlineInputBorder()),
              ),
              const SizedBox(height: 12),

              // Estimation Valeur
              TextFormField(
                controller: _valeurController,
                decoration: const InputDecoration(labelText: 'Estimation Valeur (€)', border: OutlineInputBorder()),
                keyboardType: TextInputType.number,
              ),
              const SizedBox(height: 12),

              // Probabilité Réussite
              TextFormField(
                controller: _probabiliteController,
                decoration: const InputDecoration(labelText: 'Probabilité de réussite (%)', border: OutlineInputBorder()),
                keyboardType: TextInputType.number,
              ),
              const SizedBox(height: 12),

              // Intérêt Potentiel
              TextFormField(
                controller: _interetController,
                decoration: const InputDecoration(labelText: 'Intérêt Potentiel (Produits recherchés)', border: OutlineInputBorder()),
                maxLines: 2,
              ),
              const SizedBox(height: 12),

              // Notes
              TextFormField(
                controller: _notesController,
                decoration: const InputDecoration(labelText: 'Notes / Remarques', border: OutlineInputBorder()),
                maxLines: 3,
              ),
              const SizedBox(height: 20),

              // Bouton de validation
              ElevatedButton(
                onPressed: _sauvegarderClient,
                style: ElevatedButton.styleFrom(
                  backgroundColor: const Color(0xFF2563EB),
                  padding: const EdgeInsets.symmetric(vertical: 14),
                ),
                child: const Text('Enregistrer le Client', style: TextStyle(color: Colors.white, fontSize: 16)),
              ),
            ],
          ),
        ),
      ),
    );
  }
}