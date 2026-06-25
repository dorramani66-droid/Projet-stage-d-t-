import 'dart:convert';

import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;

import '../models/client.dart';

class ClientProvider extends ChangeNotifier {
  final String baseUrl;

  ClientProvider({String? baseUrl})
    : baseUrl = baseUrl ?? 'http://10.0.2.2:8000/api';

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
