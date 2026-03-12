import 'package:flutter/material.dart';

void main() {
  runApp(const WaqqitApp());
}

class WaqqitApp extends StatelessWidget {
  const WaqqitApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      debugShowCheckedModeBanner: false,
      title: 'Waqqit',
      home: Scaffold(
        appBar: AppBar(title: const Text('Waqqit Mobile')),
        body: const Padding(
          padding: EdgeInsets.all(24),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text('Prayer-aware planning client', style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold)),
              SizedBox(height: 12),
              Text('This is a skeleton only. The server-side runtime remains WordPress + Waqqit Core.'),
              SizedBox(height: 16),
              Text('Planned tabs:'),
              Text('- Today'),
              Text('- Tasks'),
              Text('- Templates'),
              Text('- Insights'),
              Text('- Settings'),
            ],
          ),
        ),
      ),
    );
  }
}
