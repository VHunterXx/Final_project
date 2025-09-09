<script setup>
  import { Link } from '@inertiajs/vue3'
  import { Head } from '@inertiajs/vue3'
  import { ref, computed, onMounted } from 'vue';
  import { router } from '@inertiajs/vue3'
  // import { route } from 'ZiggyVue'
  import  LayoutResident  from '@/Layouts/LayoutResident.vue';
</script>

<template>
    <LayoutResident>
        <div class="tabs">
            <Link :href="route('announcement_resident')">ANNOUNCEMENTS</Link>
            <Link href="#" class="active">DISCUSSIONS</Link>
        </div>

        <Link :href="route('discussion_resident')">
          BACK TO POST
        </Link>

        <button type="button" @click="$router.visit(route('discussion_add_post_user'))">ADD TAG</button>

        <div class="post-box">
            <textarea
                v-model="postContent"
                placeholder="Write your post..."
                @input="handlePostInput"
            ></textarea>

            <div class="controls">
                <label class="attach-label">
                    📎 Attach File
                    <input type="file" />
                </label>
                <div class="word-count">{{ wordCount }}</div>
            </div>

            <div class="tag-input">
                <input
                    v-model="tagInput"
                    placeholder="Enter a tag and press Enter"
                    @keydown="handleTagKeydown"
                />
            </div>

            <div class="tags-display">
                <span class="tag" v-for="(tag, index) in tags" :key="index">
                    #{{ tag }}
                </span>
            </div>

            <div class="action-buttons">
                <button class="submit-btn" @click="submitPost">Submit</button>
                <button class="draft-btn" @click="saveDraft">Save as Draft</button>
            </div>
        </div>

        <div class="draft-box" v-show="showDrafts">
            <h3>Saved Drafts</h3>
            <div v-for="(draft, i) in drafts" :key="i" class="draft-item">
                <p>{{ draft.content }}</p>
                <div class="draft-tags">
                    <span v-for="(tag, j) in draft.tags" :key="j" class="draft-tag">
                    #{{ tag }}
                    </span>
                </div>
            </div>
        </div>
    </LayoutResident>
</template>

<script>
import { ref, computed } from 'vue'

const postContent = ref('')
const tags = ref([])
const tagInput = ref('')
const drafts = ref([])
const showDrafts = ref(false)

const wordCount = computed(() => {
  const words = postContent.value.trim().split(/\s+/).filter(Boolean)
  return `${words.length} / 250 words`
})

function handlePostInput() {
  const words = postContent.value.trim().split(/\s+/).filter(Boolean)
  if (words.length > 250) {
    postContent.value = words.slice(0, 250).join(' ')
  }
}

function handleTagKeydown(e) {
  if (e.key === 'Enter' && tagInput.value.trim() !== '') {
    e.preventDefault()
    addTag(tagInput.value.trim())
    tagInput.value = ''
  }
}

function addTag(tagText) {
  if (!tags.value.includes(tagText)) {
    tags.value.push(tagText)
  }
}

function submitPost() {
  if (!postContent.value.trim()) {
    alert('Please enter some text before submitting.')
    return
  }

  alert('Post submitted successfully!')
  resetPostForm()
}

function saveDraft() {
  if (!postContent.value.trim()) {
    alert('Nothing to save. Enter content first.')
    return
  }

  drafts.value.push({
    content: postContent.value,
    tags: [...tags.value],
  })

  showDrafts.value = true
  resetPostForm()
}

function resetPostForm() {
  postContent.value = ''
  tags.value = []
  tagInput.value = ''
}
</script>

