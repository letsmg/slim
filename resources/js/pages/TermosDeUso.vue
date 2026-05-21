<template>
  <div class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900">
    <!-- Header -->
    <header class="border-b border-slate-700/50 backdrop-blur-sm bg-slate-900/80 sticky top-0 z-50">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between">
        <router-link to="/" class="flex items-center space-x-3">
          <img :src="imgUrl('logo2.svg')" alt="Slim Fleet" class="h-8 w-auto drop-shadow-lg" />
          <span class="text-xl font-bold bg-gradient-to-r from-emerald-400 to-teal-400 bg-clip-text text-transparent">Slim Fleet</span>
        </router-link>
        <router-link to="/" class="text-slate-400 hover:text-emerald-400 text-sm transition-colors">
          &larr; Voltar
        </router-link>
      </div>
    </header>

    <!-- Conteúdo -->
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
      <div class="bg-slate-800/30 border border-slate-700/50 rounded-xl p-8 md:p-12">
        <h1 class="text-3xl font-bold text-white mb-2">Termos de Uso</h1>
        <p class="text-slate-500 text-sm mb-8">Última atualização: 18 de maio de 2026</p>

        <div class="prose prose-invert max-w-none space-y-6 text-slate-300">
          <section>
            <h2 class="text-xl font-semibold text-white mb-3">1. Aceitação dos Termos</h2>
            <p>
              Ao acessar e utilizar o Slim Fleet ("Sistema"), você declara ter lido, compreendido e aceitado
              todos os termos e condições descritos neste documento. Caso não concorde com qualquer disposição,
              você não deve utilizar o Sistema.
            </p>
          </section>

          <section>
            <h2 class="text-xl font-semibold text-white mb-3">2. Coleta de Dados de Localização</h2>
            <p>
              O Slim Fleet coleta dados de localização geográfica dos usuários e motoristas cadastrados
              durante a utilização do Sistema. Esta coleta tem como finalidade exclusiva:
            </p>
            <ul class="list-disc pl-6 mt-2 space-y-1">
              <li>Garantir a segurança das operações de transporte e logística;</li>
              <li>Permitir o rastreamento e monitoramento em tempo real da frota;</li>
              <li>Assegurar a integridade das rotas e viagens realizadas;</li>
              <li>Prover suporte em situações de emergência ou sinistros.</li>
            </ul>
          </section>

          <section>
            <h2 class="text-xl font-semibold text-white mb-3">3. Coleta de Endereço IP</h2>
            <p>
              O Sistema coleta e armazena o endereço de IP (Internet Protocol) de todos os acessos
              realizados. Esta coleta tem como finalidade:
            </p>
            <ul class="list-disc pl-6 mt-2 space-y-1">
              <li>Detectar e prevenir possíveis ataques cibernéticos;</li>
              <li>Identificar acessos indevidos ou não autorizados;</li>
              <li>Auditar e registrar trilhas de auditoria para conformidade com a ISO 27001;</li>
              <li>Garantir a segurança e integridade dos dados armazenados.</li>
            </ul>
          </section>

          <section>
            <h2 class="text-xl font-semibold text-white mb-3">4. Armazenamento e Retenção de Dados</h2>
            <p>
              Os dados coletados, incluindo informações de localização, endereços IP e dados cadastrais,
              serão armazenados em conformidade com a legislação vigente (Lei Geral de Proteção de Dados - LGPD).
              O período de retenção dos dados é de até <strong>5 (cinco) anos</strong> após o último acesso
              do usuário ao Sistema, conforme permitido pela legislação aplicável para fins de auditoria,
              cumprimento de obrigações legais e regulatórias.
            </p>
            <p class="mt-2">
              Após o período de retenção, os dados serão anonimizados ou eliminados de forma segura,
              exceto quando houver obrigação legal de manutenção por prazo superior.
            </p>
          </section>

          <section>
            <h2 class="text-xl font-semibold text-white mb-3">5. Obrigações do Usuário</h2>
            <p>Ao utilizar o Sistema, você se compromete a:</p>
            <ul class="list-disc pl-6 mt-2 space-y-1">
              <li>Fornecer informações verdadeiras, precisas e atualizadas;</li>
              <li>Não compartilhar suas credenciais de acesso com terceiros;</li>
              <li>Utilizar o Sistema apenas para fins legítimos e autorizados;</li>
              <li>Notificar imediatamente qualquer uso não autorizado de sua conta;</li>
              <li>Respeitar as leis e regulamentos aplicáveis.</li>
            </ul>
          </section>

          <section>
            <h2 class="text-xl font-semibold text-white mb-3">6. Segurança da Informação</h2>
            <p>
              O Slim Fleet adota medidas técnicas e organizacionais para proteger os dados contra
              acesso não autorizado, alteração, divulgação ou destruição, em conformidade com
              os padrões da ISO 27001. Isso inclui criptografia de dados em trânsito (TLS/SSL),
              hash seguro de senhas (Argon2id), controles de acesso baseados em papéis (RBAC)
              e monitoramento contínuo de segurança.
            </p>
          </section>

          <section>
            <h2 class="text-xl font-semibold text-white mb-3">7. Disposições Gerais</h2>
            <p>
              Estes Termos de Uso podem ser atualizados periodicamente. Recomendamos a revisão
              regular deste documento. O uso continuado do Sistema após alterações constitui
              aceitação dos novos termos. Em caso de dúvidas, entre em contato através dos
              canais oficiais do Slim Fleet.
            </p>
          </section>
        </div>
      </div>
    </div>

    <!-- Footer -->
    <footer class="border-t border-slate-700/50 py-8">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <p class="text-sm text-slate-500">
          &copy; {{ new Date().getFullYear() }} Slim Fleet. Todos os direitos reservados.
        </p>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { imgUrl } from '../config.js'
</script>
