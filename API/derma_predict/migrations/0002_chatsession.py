from django.db import migrations, models
import django.db.models.deletion


class Migration(migrations.Migration):

    dependencies = [
        ('derma_predict', '0001_initial'),
    ]

    operations = [
        migrations.CreateModel(
            name='ChatSession',
            fields=[
                ('id', models.AutoField(auto_created=True, primary_key=True, serialize=False, verbose_name='ID')),
                ('created_at', models.DateTimeField()),
                ('diseases', models.JSONField(default=list)),
                ('base_confidences', models.JSONField(default=list)),
                ('questions', models.JSONField(default=list)),
                ('answers', models.JSONField(default=list)),
                ('completed', models.BooleanField(default=False)),
                ('final_probabilities', models.JSONField(blank=True, null=True)),
                ('prediction', models.ForeignKey(on_delete=django.db.models.deletion.CASCADE, related_name='chat_sessions', to='derma_predict.predictionhistory')),
            ],
        ),
    ]

