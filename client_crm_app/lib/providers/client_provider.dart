import 'dart:convert';

import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;

import '../models/client.dart';

class ClientProvider extends ChangeNotifier {
  final String baseUrl;
  bool isLoading = false;
  List<Map<String, dynamic>> clients = [];
  String? errorMessage;

  ClientProvider({String? baseUrl})
    : baseUrl = baseUrl ?? 'http://localhost:8000/api';

  Future<void> fetchClients() async {
    isLoading = true;
    errorMessage = null;
    notifyListeners();

    try {
      final response = await http.get(Uri.parse('$baseUrl/clients-potentiels'));

      if (response.statusCode == 200) {
        final decoded = jsonDecode(response.body);

        if (decoded is List) {
          clients = decoded
              .whereType<Map<String, dynamic>>()
              .map((item) => Map<String, dynamic>.from(item))
              .toList();
        } else if (decoded is Map<String, dynamic> && decoded['data'] is List) {
          clients = (decoded['data'] as List)
              .whereType<Map<String, dynamic>>()
              .map((item) => Map<String, dynamic>.from(item))
              .toList();
        } else {
          clients = [];
        }
      } else {
        clients = [];
        errorMessage = 'Impossible de charger les clients';
      }
    } catch (e) {
      clients = [];
      errorMessage = 'Erreur réseau: $e';
    } finally {
      isLoading = false;
      notifyListeners();
    }
  }

  Future<bool> addClient(ClientPotentiel client) async {
    final uri = Uri.parse('$baseUrl/clients-potentiels');
    final response = await http.post(
      uri,
      headers: {'Content-Type': 'application/json'},
      body: jsonEncode(client.toJson()),
    );

    return response.statusCode == 201 || response.statusCode == 200;
  }
}
