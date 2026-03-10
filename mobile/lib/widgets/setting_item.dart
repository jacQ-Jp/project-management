import 'package:flutter/material.dart';

class SettingItem extends StatelessWidget {
  final String title;
  final VoidCallback? onTap;
  final IconData? icon;

  const SettingItem({
    super.key,
    required this.title,
    this.onTap,
    this.icon,
  });

  @override
  Widget build(BuildContext context) {
    return ListTile(
      leading: Icon(icon ?? Icons.arrow_right, color: Colors.grey[700]),
      title: Text(
        title,
        style: const TextStyle(fontSize: 16),
      ),
      trailing: const Icon(Icons.chevron_right),
      onTap: onTap,
    );
  }
}
