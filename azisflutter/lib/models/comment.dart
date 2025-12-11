import 'user.dart';

class Comment {
  final int id;
  final int newsId;
  final int userId;
  final String content;
  final User user;
  final DateTime createdAt;

  Comment({
    required this.id,
    required this.newsId,
    required this.userId,
    required this.content,
    required this.user,
    required this.createdAt,
  });

  factory Comment.fromJson(Map<String, dynamic> json) {
    return Comment(
      id: json['id'] is String ? int.parse(json['id']) : json['id'],
      newsId: json['news_id'] is String ? int.parse(json['news_id']) : json['news_id'],
      userId: json['user_id'] is String ? int.parse(json['user_id']) : json['user_id'],
      content: json['content'],
      user: User.fromJson(json['user']),
      createdAt: DateTime.parse(json['created_at']),
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'news_id': newsId,
      'user_id': userId,
      'content': content,
      'user': user.toJson(),
      'created_at': createdAt.toIso8601String(),
    };
  }
}
