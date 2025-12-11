import 'dart:convert';
import 'package:http/http.dart' as http;
import '../config/api_config.dart';
import '../models/comment.dart';

class CommentService {
  Future<Comment> addComment(int newsId, String content) async {
    try {
      final response = await http.post(
        Uri.parse('${ApiConfig.apiUrl}/news/$newsId/comments'),
        headers: await ApiConfig.getHeaders(requiresAuth: true),
        body: json.encode({
          'content': content,
        }),
      );

      if (response.statusCode == 201) {
        final data = json.decode(response.body);
        return Comment.fromJson(data['data']);
      } else {
        throw Exception('Failed to add comment');
      }
    } catch (e) {
      throw Exception('Error: $e');
    }
  }

  Future<void> deleteComment(int commentId) async {
    try {
      final response = await http.delete(
        Uri.parse('${ApiConfig.apiUrl}/comments/$commentId'),
        headers: await ApiConfig.getHeaders(requiresAuth: true),
      );

      if (response.statusCode != 200) {
        throw Exception('Failed to delete comment');
      }
    } catch (e) {
      throw Exception('Error: $e');
    }
  }
}
