import 'dart:convert';
import 'package:http/http.dart' as http;
import '../config/api_config.dart';
import '../models/news.dart';

class NewsService {
  Future<List<News>> getNews({String? category}) async {
    try {
      String url = '${ApiConfig.apiUrl}/news';
      if (category != null && category != 'sorotan') {
        url += '?category=$category';
      }
      
      final response = await http.get(
        Uri.parse(url),
        headers: await ApiConfig.getHeaders(),
      );

      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        final List<dynamic> newsData = data['data'];
        return newsData.map((json) => News.fromJson(json)).toList();
      } else {
        throw Exception('Failed to load news');
      }
    } catch (e) {
      throw Exception('Error: $e');
    }
  }

  Future<News> getNewsDetail(int id) async {
    try {
      final response = await http.get(
        Uri.parse('${ApiConfig.apiUrl}/news/$id'),
        headers: await ApiConfig.getHeaders(),
      );

      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        return News.fromJson(data['data']);
      } else {
        throw Exception('Failed to load news detail');
      }
    } catch (e) {
      throw Exception('Error: $e');
    }
  }
}
